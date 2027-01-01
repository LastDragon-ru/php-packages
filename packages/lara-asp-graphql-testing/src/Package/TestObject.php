<?php declare(strict_types = 1);

namespace LastDragon_ru\LaraASP\GraphQL\Testing\Package;

use Illuminate\Database\Eloquent\Model;
use Override;

/**
 * @internal
 *
 * @property string $id
 * @property string $value
 */
class TestObject extends Model {
    /**
     * @var ?string
     */
    #[Override]
    protected $table = 'test_objects';

    /**
     * @var string
     */
    #[Override]
    protected $keyType = 'string';

    /**
     * @var bool
     */
    #[Override]
    public $incrementing = false;
}
