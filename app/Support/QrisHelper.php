<?php

namespace App\\Support;

use InvalidArgumentException;

class QrisHelper
{
    public static function makeDynamic(string $payload, int $amount): string
    {
        if ($amount < 1) {
            throw new InvalidArgumentException('Nominal QRIS harus lebih dari nol.');
        }

        $payload = trim($payload);
        $tags = self::parse($payload);
        $crcIndex = array_search('63', array_column($tags, 'id'), true);

        if ($crcIndex === false || $crcIndex !== count($tags) - 1) {
            throw new InvalidArgumentException('Payload QRIS tidak memiliki tag CRC di bagian akhir.');
        }

        $crcTag = $tags[$crcIndex];
        if ($crcTag['length'] !== 4 || strlen($crcTag['value']) !== 4) {
            throw new InvalidArgumentException('Format CRC QRIS tidak valid.');
        }

        $originalBase = substr($payload, 0, -4);
        if (strtoupper($crcTag['value']) !== self::crc16($originalBase)) {
            throw new InvalidArgumentException('CRC payload QRIS tidak valid. Periksa kembali QR merchant.');
        }

        $initIndex = array_search('01', array_column($tags, 'id'), true);
        if ($initIndex === false || ! in_array($tags[$initIndex]['value'], ['11', '12'], true)) {
            throw new InvalidArgumentException('Metode inisiasi QRIS tidak didukung.');
        }

        $tags[$initIndex]['value'] = '12';
        $tags[$initIndex]['length'] = 2;

        $amountValue = (string) $amount;
        $amountTag = ['id' => '54', 'length' => strlen($amountValue), 'value' => $amountValue];
        $amountIndex = array_search('54', array_column($tags, 'id'), true);

        if ($amountIndex === false) {
            array_splice($tags, $crcIndex, 0, [$amountTag]);
        } else {
            $tags[$amountIndex] = $amountTag;
        }

        $body = '';
        foreach ($tags as $tag) {
            if ($tag['id'] === '63') {
                continue;
            }
            $length = strlen($tag['value']);
            if ($length > 99) {
                throw new InvalidArgumentException('Nilai tag QRIS terlalu panjang.');
            }
            $body .= $tag['id'].str_pad((string) $length, 2, '0', STR_PAD_LEFT).$tag['value'];
        }

        $toCheck = $body.'6304';

        return $toCheck.self::crc16($toCheck);
    }

    private static function parse(string $payload): array
    {
        $tags = [];
        $offset = 0;
        $totalLength = strlen($payload);

        while ($offset < $totalLength) {
            if ($offset + 4 > $totalLength) {
                throw new InvalidArgumentException('Struktur TLV QRIS tidak lengkap.');
            }
            $id = substr($payload, $offset, 2);
            $lengthText = substr($payload, $offset + 2, 2);
            if (! ctype_digit($id) || ! ctype_digit($lengthText)) {
                throw new InvalidArgumentException('Tag QRIS tidak valid.');
            }
            $length = (int) $lengthText;
            $value = substr($payload, $offset + 4, $length);
            if (strlen($value) !== $length) {
                throw new InvalidArgumentException('Panjang data QRIS tidak sesuai.');
            }
            $tags[] = ['id' => $id, 'length' => $length, 'value' => $value];
            $offset += 4 + $length;
        }

        return $tags;
    }

    private static function crc16(string $value): string
    {
        $crc = 0xFFFF;
        foreach (str_split($value) as $character) {
            $crc ^= ord($character) << 8;
            for ($bit = 0; $bit < 8; $bit++) {
                $crc = ($crc & 0x8000) ? (($crc << 1) ^ 0x1021) : ($crc << 1);
                $crc &= 0xFFFF;
            }
        }

        return strtoupper(str_pad(dechex($crc), 4, '0', STR_PAD_LEFT));
    }
}
