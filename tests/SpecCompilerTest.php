<?php

namespace FileEye\MediaProbe\Test;

use FileEye\MediaProbe\Collection\CollectionFactory;
use Symfony\Component\Filesystem\Filesystem;

/**
 * Test compilation of a set of MediaProbe specification YAML files.
 */
class SpecCompilerTest extends MediaProbeTestCaseBase
{
    /** @var Filesystem */
    private Filesystem $fs;

    /** @var string */
    private string $testResourceDirectory;

    /**
     * {@inheritdoc}
     */
    public function setUp(): void
    {
        parent::setUp();
        $this->testResourceDirectory = __DIR__ . '/TestClasses';
        $this->fs = new Filesystem();
        $this->fs->mkdir($this->testResourceDirectory);
    }

    /**
     * {@inheritdoc}
     */
    public function tearDown(): void
    {
        $this->fs->remove($this->testResourceDirectory);
        CollectionFactory::setCollectionIndex(null);
        parent::tearDown();
    }

    public function testGeneratedCollectionsHaveTypedMaps(): void
    {
        $namespace = 'FileEye\\MediaProbe\\Test\\TestClasses';
        $specDirectory = dirname(__DIR__) . '/specs';

        $compiler = new \FileEye\MediaProbe\Utility\SpecCompiler();
        $compiler->compile(
            $specDirectory,
            $this->testResourceDirectory,
            $namespace,
            $this->testResourceDirectory,
            $namespace,
        );

        $index = file_get_contents($this->testResourceDirectory . '/CollectionIndex.php');
        $format = file_get_contents($this->testResourceDirectory . '/Format.php');

        $this->assertStringContainsString('public static array $map =', $index);
        $this->assertStringContainsString('protected static array $map =', $format);
    }

    /**
     * Tests that compiling an invalid YAML file raises exception.
     */
/*    public function testInvalidYaml()
    {
        $this->expectException(ParseException::class);
        $compiler = new SpecCompiler();
        $compiler->compile(__DIR__ . '/fixtures/spec/invalid_yaml', $this->testResourceDirectory, 'FileEye\MediaProbe\Test\TestClasses');
    }

    /**
     * Tests compiling a valid specifications stub set.
     */
/*    public function testValidStubSpec()
    {
        $compiler = new SpecCompiler();
        $compiler->compile(__DIR__ . '/fixtures/spec/valid_stub', $this->testResourceDirectory, 'FileEye\MediaProbe\Test\TestClasses');
        CollectionFactory::setCollectionIndex(Core::class);
        $this->assertCount(4, CollectionFactory::listCollections());

        $tiff_mock = $this->getMockBuilder(Tiff::class)
            ->disableOriginalConstructor()
            ->getMock();

        $ifd_0 = new Ifd(new ItemDefinition(CollectionFactory::get('Ifd0'), DataFormat::LONG), $tiff_mock);
        $ifd_exif = new Ifd(new ItemDefinition($ifd_0->getCollection()->getItemCollection(0x8769), DataFormat::LONG), $ifd_0);

        $this->assertEquals(0x0100, $ifd_0->getCollection()->getItemCollectionByName('ImageWidth')->getPropertyValue('item'));
        $this->assertEquals(0x8769, $ifd_0->getCollection()->getItemCollectionByName('ExifIFD')->getPropertyValue('item'));
        $this->assertEquals(0x829A, $ifd_exif->getCollection()->getItemCollectionByName('ExposureTime')->getPropertyValue('item'));

        // Compression is missing from the stub specs.
        $this->assertNull($ifd_0->getCollection()->getItemCollectionByName('Compression'));
    }
*/
}
