<?php

namespace FileEye\MediaProbe\Test;

use FileEye\MediaProbe\Data\DataElement;
use FileEye\MediaProbe\Model\BlockBase;
use PHPUnit\Framework\MockObject\MockObject;

class EntryTestBase extends MediaProbeTestCaseBase
{
    protected MockObject $mockParentElement;
    protected MockObject $mockDataElement;

    public function setUp(): void
    {
        parent::setUp();
        $this->mockParentElement = $this->getMockBuilder(BlockBase::class)
          ->disableOriginalConstructor()
          ->getMock();
        $this->mockDataElement = $this->getMockBuilder(DataElement::class)
          ->disableOriginalConstructor()
          ->getMock();
    }
}
