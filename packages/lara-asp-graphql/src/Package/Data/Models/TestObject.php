<?php declare(strict_types = 1);

namespace LastDragon_ru\LaraASP\GraphQL\Package\Data\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use LastDragon_ru\LaraASP\Eloquent\Concerns\WithoutTimestamps;
use Override;

/**
 * @internal
 *
 * @property string $id
 * @property string $value
 */
class TestObject extends Model {
    /**
     * @use HasFactory<TestObjectFactory>
     */
    use HasFactory;
    use WithoutTimestamps;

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

    protected static function newFactory(): TestObjectFactory {
        return TestObjectFactory::new();
    }
}
