<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_AsBinary;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_GeomFromText;
use PHPUnit\Framework\Attributes\Test;
use Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\ByteaAssertionTrait;

final class ST_AsBinaryTest extends SpatialOperatorTestCase
{
    use ByteaAssertionTrait;

    protected function getStringFunctions(): array
    {
        return [
            'ST_ASBINARY' => ST_AsBinary::class,
            'ST_GEOMFROMTEXT' => ST_GeomFromText::class,
        ];
    }

    #[Test]
    public function returns_the_binary_from_a_wkt_literal(): void
    {
        $dql = "SELECT ST_ASBINARY(ST_GEOMFROMTEXT('POINT(1 2)')) as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id = 1";

        $result = $this->executeDqlQuery($dql);
        $this->assertByteaEquals('0101000000000000000000f03f0000000000000040', $result[0]['result']);
    }

    #[Test]
    public function returns_the_binary_from_an_entity_field(): void
    {
        $dql = 'SELECT ST_ASBINARY(g.geometry2) as result
                FROM '.ContainsGeometries::class.' g
                WHERE g.id = 1';

        $result = $this->executeDqlQuery($dql);
        $this->assertByteaEquals('0101000000000000000000f03f000000000000f03f', $result[0]['result']);
    }

    #[Test]
    public function returns_the_binary_with_byte_order(): void
    {
        $dql = "SELECT ST_ASBINARY(g.geometry2, 'XDR') as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id = 1";

        $result = $this->executeDqlQuery($dql);
        $this->assertByteaEquals('00000000013ff00000000000003ff0000000000000', $result[0]['result']);
    }
}
