<?php

namespace Dynamic\ImageUpload\Tests;

use Dynamic\ImageUpload\ImageUploadField;
use Dynamic\ImageUpload\Tests\Field\CustomImageUploadField;
use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Assets\Image;
use SilverStripe\Core\Config\Config;
use SilverStripe\Core\Convert;
use SilverStripe\Dev\SapphireTest;
use SilverStripe\Model\List\ArrayList;

/**
 * Class ImageUploadFieldTest
 */
class ImageUploadFieldTest extends SapphireTest
{
    /**
     * @var bool
     */
    protected $usesDatabase = true;

    /**
     *
     */
    public function test__construct()
    {
        $field = ImageUploadField::create('Image');
        $this->assertInstanceOf(UploadField::class, $field);
    }

    /**
     *
     */
    public function testItemsArePassedToUploadField()
    {
        // UploadField keeps only the files that are saved and that the member can view
        $this->logInWithPermission('ADMIN');
        $image = Image::create(['Title' => 'Test image']);
        $image->write();

        $field = ImageUploadField::create('Image', 'Image', ArrayList::create([$image]));
        $this->assertSame([$image->ID], $field->getItems()->column('ID'));
    }

    /**
     *
     */
    public function testMaxUpload()
    {
        $this->assertEquals(1024000, ImageUploadField::config()->get('max_upload'));
        Config::modify()->set(ImageUploadField::class, 'max_upload', 512000);
        $this->assertEquals(512000, ImageUploadField::config()->get('max_upload'));
    }

    /**
     *
     */
    public function testINIUploadLimitCheck()
    {
        $iniMax = Convert::memstring2bytes(ini_get('post_max_size'));
        $over = $iniMax * 2;
        $under = $iniMax / 2;

        Config::modify()->set(ImageUploadField::class, 'max_upload', $over);
        $imageField = ImageUploadField::create('testField');
        $this->assertEquals($imageField->getValidator()->getAllowedMaxFileSize(), $iniMax);

        Config::modify()->set(ImageUploadField::class, 'max_upload', $under);
        $imageField2 = ImageUploadField::create('testField2');
        $this->assertEquals($imageField2->getValidator()->getAllowedMaxFileSize(), $under);
    }

    /**
     *
     */
    public function testExtendedField()
    {
        $imageField = CustomImageUploadField::create('testImageField');
        $this->assertEquals(512000, $imageField->getValidator()->getAllowedMaxFileSize());

        Config::modify()->set(CustomImageUploadField::class, 'max_upload', 256000);
        $imageField2 = CustomImageUploadField::create('testImageField2');
        $this->assertEquals(256000, $imageField2->getValidator()->getAllowedMaxFileSize());
    }
}
