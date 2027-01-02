<?php declare(strict_types = 1);

namespace LastDragon_ru\LaraASP\Eloquent\Package\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use LastDragon_ru\LaraASP\Eloquent\Concerns\WithoutTimestamps;
use Override;

/**
 * @internal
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

    protected static function newFactory(): TestObjectFactory {
        return TestObjectFactory::new();
    }
}
