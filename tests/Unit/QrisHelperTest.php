<?php

namespace Tests\\Unit;

use App\\Support\\QrisHelper;
use InvalidArgumentException;
use PHPUnit\\Framework\\TestCase;

class QrisHelperTest extends TestCase
{
    private const STATIC_PAYLOAD = '00020101021126640017ID.CO.BANKBSI.WWW0118936004510000512719021000005940910303UMI51440014ID.CO.QRIS.WWW0215ID10253933719150303UMI5204581253033605802ID5907MIESIKO6011LHOKSEUMAWE610524314630400DB';

    public function test_it_converts_static_qris_to_dynamic_amount_and_recalculates_crc(): void
    {
        $dynamic = QrisHelper::makeDynamic(self::STATIC_PAYLOAD, 27500);

        $this->assertStringContainsString('010212', $dynamic);
        $this->assertStringContainsString('540527500', $dynamic);
        $this->assertStringEndsWith('6304'.substr($dynamic, -4), $dynamic);
        $this->assertNotSame(self::STATIC_PAYLOAD, $dynamic);
    }

    public function test_it_rejects_invalid_amount(): void
    {
        $this->expectException(InvalidArgumentException::class);
        QrisHelper::makeDynamic(self::STATIC_PAYLOAD, 0);
    }

    public function test_it_rejects_invalid_merchant_crc(): void
    {
        $this->expectException(InvalidArgumentException::class);
        QrisHelper::makeDynamic(substr(self::STATIC_PAYLOAD, 0, -4).'FFFF', 10000);
    }
}
