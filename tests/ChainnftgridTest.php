<?php
/**
 * Tests for ChainNFTGrid
 */

use PHPUnit\Framework\TestCase;
use Chainnftgrid\Chainnftgrid;

class ChainnftgridTest extends TestCase {
    private Chainnftgrid $instance;

    protected function setUp(): void {
        $this->instance = new Chainnftgrid(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Chainnftgrid::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
