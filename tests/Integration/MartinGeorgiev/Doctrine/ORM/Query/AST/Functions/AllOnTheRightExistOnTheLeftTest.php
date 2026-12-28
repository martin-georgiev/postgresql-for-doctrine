<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsJsons;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\AllOnTheRightExistOnTheLeft;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Arr;
use PHPUnit\Framework\Attributes\Test;

final class AllOnTheRightExistOnTheLeftTest extends JsonTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ALL_ON_RIGHT_EXIST_ON_LEFT' => AllOnTheRightExistOnTheLeft::class,
            'ARR' => Arr::class,
        ];
    }

    #[Test]
    public function returns_whether_every_key_exists_from_an_entity_field(): void
    {
        $dql = 'SELECT ALL_ON_RIGHT_EXIST_ON_LEFT(t.jsonbObject1, ARR(\'name\', \'age\')) as result 
                FROM '.ContainsJsons::class.' t 
                WHERE t.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertTrue($result[0]['result']);
    }
}
