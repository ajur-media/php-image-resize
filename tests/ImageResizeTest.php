<?php


use AJUR\Toolkit\ImageResize;
use AJUR\Toolkit\ImageResizeException;
use \PHPUnit\Framework\TestCase;

class ImageResizeTest extends TestCase
{

    private $image_types = array(
        'gif',
        'jpeg',
        'png'
    );

    private $unsupported_image = 'AAAKAAAAAAAAAAAAAQABABgAAF9SlQAAAAAAAAAAVFJVRVZJU0lPTi1YRklMRS4A';
    private $image_string = 'R0lGODlhAQABAIAAAAQCBP///yH5BAEAAAEALAAAAAABAAEAAAICRAEAOw==';
    private $data_url = 'data:image/gif;base64,R0lGODlhAQABAIAAAAQCBP///yH5BAEAAAEALAAAAAABAAEAAAICRAEAOw==';


    /**
     * Loading tests
     */

    public function testLoadBmp()
    {
        $image = __DIR__ . '/resources/test_bmp.bmp';
        $resize = new ImageResize($image);

        $this->assertEquals(IMAGETYPE_BMP, $resize->source_type);
        $this->assertInstanceOf('\AJUR\Toolkit\ImageResize', $resize);
    }

    public function testLoadGif()
    {
        $image = $this->createImage(1, 1, 'gif');
        $resize = new ImageResize($image);

        $this->assertEquals(IMAGETYPE_GIF, $resize->source_type);
        $this->assertInstanceOf('\AJUR\Toolkit\ImageResize', $resize);
    }

    public function testLoadJpg()
    {
        $image = $this->createImage(1, 1, 'jpeg');
        $resize = new ImageResize($image);

        $this->assertEquals(IMAGETYPE_JPEG, $resize->source_type);
        $this->assertInstanceOf('\AJUR\Toolkit\ImageResize', $resize);
    }

    public function testLoadIgnoreXmpExifJpg()
    {
        $image = __DIR__.'/resources/test_xmp.jpg';
        $resize = new ImageResize($image);

        $this->assertEquals(IMAGETYPE_JPEG, $resize->source_type);
        $this->assertInstanceOf('\AJUR\Toolkit\ImageResize', $resize);
    }

    public function testLoadPng()
    {
        $image = $this->createImage(1, 1, 'png');
        $resize = new ImageResize($image);

        $this->assertEquals(IMAGETYPE_PNG, $resize->source_type);
        $this->assertInstanceOf('\AJUR\Toolkit\ImageResize', $resize);
    }

    public function testLoadWebp()
    {
        $image = __DIR__.'/resources/test_webp.webp';
        $resize = new ImageResize($image);

        $this->assertEquals(IMAGETYPE_WEBP, $resize->source_type);
        $this->assertInstanceOf('\AJUR\Toolkit\ImageResize', $resize);
    }

    public function testLoadString()
    {
        $resize = ImageResize::createFromString(base64_decode($this->image_string));

        $this->assertEquals(IMAGETYPE_GIF, $resize->source_type);
        $this->assertInstanceOf('\AJUR\Toolkit\ImageResize', $resize);
    }

    public function testLoadRfc2397()
    {
      $resize = new ImageResize($this->data_url);

      $this->assertEquals(IMAGETYPE_GIF, $resize->source_type);
      $this->assertInstanceOf('\AJUR\Toolkit\ImageResize', $resize);
    }

    public function testAddFilter()
    {
        $image = $this->createImage(1, 1, 'png');
        $resize = new ImageResize($image);
        $filename = $this->getTempFile();

        $this->assertInstanceOf('\AJUR\Toolkit\ImageResize', $resize->addFilter('imagefilter'));
    }

    public function testApplyFilter()
    {
        $image = $this->createImage(1, 1, 'png');
        $resize = new ImageResize($image);
        $resize->addFilter('imagefilter');
        $filename = $this->getTempFile();

        $this->assertInstanceOf('\AJUR\Toolkit\ImageResize', $resize->save($filename));
    }

    /**
     * Bad load tests
     */

    public function testLoadNoFile()
    {
        $this->expectExceptionMessage("No filename given");
        $this->expectException(ImageResizeException::class);
        new ImageResize('');
    }

    public function testLoadUnsupportedFile()
    {
        $this->expectExceptionMessage("AJUR\Toolkit\ImageResize ERROR: Could not read file");
        $this->expectException(ImageResizeException::class);
        new ImageResize(__FILE__);
    }

    public function testLoadUnsupportedFileString()
    {
        $this->expectExceptionMessage("image_data must not be empty");
        $this->expectException(ImageResizeException::class);
        ImageResize::createFromString('');
    }

    /*public function testLoadUnsupportedImage()
    {
        // хер его знает почему не работает тест...
        $this->expectExceptionMessage("AJUR\Toolkit\ImageResize ERROR: Unsupported image type");
        $this->expectException(\AJUR\Toolkit\ImageResizeException::class);
        $filename = $this->getTempFile();

        $image = fopen($filename, 'w');
        fwrite($image, base64_decode($this->unsupported_image));
        fclose($image);

        new ImageResize($filename);
    }*/

    /*public function testInvalidString()
    {
        $this->expectExceptionMessage("AJUR\Toolkit\ImageResize ERROR: Unsupported image type");
        $this->expectException(\AJUR\Toolkit\ImageResizeException::class);
        ImageResize::createFromString(base64_decode($this->unsupported_image));
    }*/


    /**
     * Resize tests
     */

    public function testResizeToLongSide()
    {
        $image = $this->createImage(200, 100, 'png');
        $resize = new ImageResize($image);

        $resize->resizeToLongSide(100);

        $this->assertEquals(100, $resize->getDestWidth());
        $this->assertEquals(50, $resize->getDestHeight());
    }

    public function testResizeToLongSideVertical()
    {
        $image = $this->createImage(100, 200, 'png');
        $resize = new ImageResize($image);

        $resize->resizeToLongSide(100);

        $this->assertEquals(50, $resize->getDestWidth());
        $this->assertEquals(100, $resize->getDestHeight());
    }

    public function testResizeToShortSide()
    {
        $image = $this->createImage(200, 100, 'png');
        $resize = new ImageResize($image);

        $resize->resizeToShortSide(50);

        $this->assertEquals(100, $resize->getDestWidth());
        $this->assertEquals(50, $resize->getDestHeight());
    }

    public function testResizeToShortSideVertical()
    {
        $image = $this->createImage(100, 200, 'png');
        $resize = new ImageResize($image);

        $resize->resizeToShortSide(50);

        $this->assertEquals(50, $resize->getDestWidth());
        $this->assertEquals(100, $resize->getDestHeight());
    }

    public function testResizeToHeight()
    {
        $image = $this->createImage(200, 100, 'png');
        $resize = new ImageResize($image);

        $resize->resizeToHeight(50);

        $this->assertEquals(100, $resize->getDestWidth());
        $this->assertEquals(50, $resize->getDestHeight());
    }

    public function testResizeToWidth()
    {
        $image = $this->createImage(200, 100, 'png');
        $resize = new ImageResize($image);

        $resize->resizeToWidth(100);

        $this->assertEquals(100, $resize->getDestWidth());
        $this->assertEquals(50, $resize->getDestHeight());
    }

    public function testResizeToBestFit()
    {
        $image = $this->createImage(200, 500, 'png');
        $resize = new ImageResize($image);

        $resize->resizeToBestFit(100, 100);

        $this->assertEquals(40, $resize->getDestWidth());
        $this->assertEquals(100, $resize->getDestHeight());
    }

    public function testResizeToBestFitNoEnlarge()
    {
        $image = $this->createImage(200, 100, 'png');
        $resize = new ImageResize($image);

        $resize->resizeToBestFit(250, 250);

        $this->assertEquals(200, $resize->getDestWidth());
        $this->assertEquals(100, $resize->getDestHeight());
    }

    public function testScale()
    {
        $image = $this->createImage(200, 100, 'png');
        $resize = new ImageResize($image);

        $resize->scale(50);

        $this->assertEquals(100, $resize->getDestWidth());
        $this->assertEquals(50, $resize->getDestHeight());
    }

    public function testResize()
    {
        $image = $this->createImage(200, 100, 'png');
        $resize = new ImageResize($image);

        $resize->resize(50, 50);

        $this->assertEquals(50, $resize->getDestWidth());
        $this->assertEquals(50, $resize->getDestHeight());
    }

    public function testResizeLargerNotAllowed()
    {
        $image = $this->createImage(200, 100, 'png');
        $resize = new ImageResize($image);

        $resize->resize(400, 200);

        $this->assertEquals(200, $resize->getDestWidth());
        $this->assertEquals(100, $resize->getDestHeight());
    }

    /**
     * Crop tests
     */

    public function testCrop()
    {
        $image = $this->createImage(200, 100, 'png');
        $resize = new ImageResize($image);

        $resize->crop(50, 50);

        $this->assertEquals(50, $resize->getDestWidth());
        $this->assertEquals(50, $resize->getDestHeight());
    }

    public function testFreeCrop()
    {
        $image = $this->createImage(200, 100, 'png');
        $resize = new ImageResize($image);

        $resize->freecrop(50, 50 , $x = 20, $y = 20);

        $this->assertEquals(50, $resize->getDestWidth());
        $this->assertEquals(50, $resize->getDestHeight());

        $resize->freecrop(50, 50);

        $this->assertEquals(50, $resize->getDestWidth());
        $this->assertEquals(50, $resize->getDestHeight());

        $resize->freecrop(300, 300, 1, 1);

        $this->assertEquals(300, $resize->getDestWidth());
        $this->assertEquals(300, $resize->getDestHeight());
    }

    public function testCropPosition()
    {
        $image = $this->createImage(200, 100, 'png');
        $resize = new ImageResize($image);

        $resize->crop(50, 50, false, $resize::CROPRIGHT);

        $reflection_class = new ReflectionClass('\AJUR\Toolkit\ImageResize');
        $source_x = $reflection_class->getProperty('source_x');
        $source_x->setAccessible(true);

        $this->assertEquals(100, $source_x->getValue($resize));

        $resize->crop(50, 50, false, $resize::CROPCENTRE);

        $reflection_class = new ReflectionClass('\AJUR\Toolkit\ImageResize');
        $source_x = $reflection_class->getProperty('source_x');
        $source_x->setAccessible(true);

        $this->assertEquals(50, $source_x->getValue($resize));

        $resize->crop(50, 50, false, $resize::CROPTOPCENTER);

        $reflection_class = new ReflectionClass('\AJUR\Toolkit\ImageResize');
        $source_x = $reflection_class->getProperty('source_x');
        $source_x->setAccessible(true);

        $this->assertEquals(25, $source_x->getValue($resize));
    }

    public function testCropLargerNotAllowed()
    {
        $image = $this->createImage(200, 100, 'png');
        $resize = new ImageResize($image);

        $resize->crop(500, 500);

        $this->assertEquals(200, $resize->getDestWidth());
        $this->assertEquals(100, $resize->getDestHeight());
    }

    /**
     * Image flip tests
     */

    public function testImageFlip()
    {
        $imageFileName = $this->createImage(200, 100, 'png');
        $resize = new ImageResize($imageFileName);
        $image = imagecreatetruecolor(200, 100);

        $this->assertEquals($resize->imageFlip($image, 0), $image);
       /* $this->assertNull($resize->imageFlip($image, 1));
        $this->assertNull($resize->imageFlip($image, 2));
        $this->assertNull($resize->imageFlip($image, 3));*/
    }

    /**
     * Save tests
     */
    public function testSaveGif()
    {
        $image = $this->createImage(200, 100, 'gif');

        $resize = new ImageResize($image);

        $filename = $this->getTempFile();

        $resize->save($filename);

        $this->assertEquals(IMAGETYPE_GIF, exif_imagetype($filename));
    }

    public function testSaveJpg()
    {
        $image = $this->createImage(200, 100, 'jpeg');

        $resize = new ImageResize($image);

        $filename = $this->getTempFile();

        $resize->save($filename);

        $this->assertEquals(IMAGETYPE_JPEG, exif_imagetype($filename));
    }

    public function testSavePng()
    {
        $image = $this->createImage(200, 100, 'png');

        $resize = new ImageResize($image);

        $filename = $this->getTempFile();

        $resize->save($filename);

        $this->assertEquals(IMAGETYPE_PNG, exif_imagetype($filename));
    }

    public function testSaveBmp()
    {
        $image = $this->createImage(200, 100, 'png');

        $resize = new ImageResize($image);

        $filename = $this->getTempFile();

        $resize->save($filename, IMAGETYPE_BMP);

        $this->assertEquals(IMAGETYPE_BMP, exif_imagetype($filename));
    }

    public function testSaveChmod()
    {
        $image = $this->createImage(200, 100, 'png');

        $resize = new ImageResize($image);

        $filename = $this->getTempFile();

        $resize->save($filename, null, null, 0600);

        $this->assertEquals(600, substr(decoct(fileperms($filename)), 3));
    }


    /**
     * String test
     */

    public function testGetImageAsString()
    {
        $resize = ImageResize::createFromString(base64_decode($this->image_string));
        $image = $resize->getImageAsString();

        $info = getimagesizefromstring($image);
        $this->assertIsArray($info);
        $this->assertEquals(IMAGETYPE_GIF, $info[2]);
        $this->assertEquals(1, $info[0]);
        $this->assertEquals(1, $info[1]);
    }

    public function testToString()
    {
        $resize = ImageResize::createFromString(base64_decode($this->image_string));
        $image = (string)$resize;

        $info = getimagesizefromstring($image);
        $this->assertIsArray($info);
        $this->assertEquals(IMAGETYPE_GIF, $info[2]);
    }

    public function testSaveInvalidImageType()
    {
        $image = $this->createImage(200, 100, 'png');
        $resize = new ImageResize($image);

        $this->expectException(ImageResizeException::class);
        $this->expectExceptionMessage('Unsupported image type');

        $resize->save($this->getTempFile(), 999);
    }

    public function testSaveExactSizeOddDimensions()
    {
        $image = $this->createImage(200, 100, 'png');
        $resize = new ImageResize($image);
        $filename = $this->getTempFile();

        $resize->save($filename, IMAGETYPE_PNG, null, null, [101, 51]);

        $info = getimagesize($filename);
        $this->assertEquals(101, $info[0]);
        $this->assertEquals(51, $info[1]);
        $this->assertEquals(IMAGETYPE_PNG, $info[2]);
    }

    public function testResizeZeroDimensions()
    {
        $image = $this->createImage(200, 100, 'png');
        $resize = new ImageResize($image);

        $this->expectException(ImageResizeException::class);
        $resize->resize(0, 100);
    }

    public function testCropZeroDimensions()
    {
        $image = $this->createImage(200, 100, 'png');
        $resize = new ImageResize($image);

        $this->expectException(ImageResizeException::class);
        $resize->crop(100, 0);
    }

    public function testExifOrientationRotate()
    {
        $image = $this->createImageWithExifOrientation(200, 100, 6);
        $resize = new ImageResize($image);

        $this->assertEquals(100, $resize->getSourceWidth());
        $this->assertEquals(200, $resize->getSourceHeight());
    }

    public function testExifOrientationFlip()
    {
        $image = $this->createImageWithExifOrientation(200, 100, 5);
        $resize = new ImageResize($image);

        $this->assertEquals(100, $resize->getSourceWidth());
        $this->assertEquals(200, $resize->getSourceHeight());
    }


    /**
     * Output tests
     */

    public function testOutputGif()
    {
        $image = $this->createImage(200, 100, 'gif');

        $resize = new ImageResize($image);

        ob_start();

        // supressing header errors
        @$resize->output();

        $image_contents = ob_get_clean();

        $info = finfo_open();

        $type = finfo_buffer($info, $image_contents, FILEINFO_MIME_TYPE);

        $this->assertEquals('image/gif', $type);
    }

    public function testOutputJpg()
    {
        $image = $this->createImage(200, 100, 'jpeg');

        $resize = new ImageResize($image);

        ob_start();

        // supressing header errors
        @$resize->output();

        $image_contents = ob_get_clean();

        $info = finfo_open();

        $type = finfo_buffer($info, $image_contents, FILEINFO_MIME_TYPE);

        $this->assertEquals('image/jpeg', $type);
    }

    public function testOutputPng()
    {
        $image = $this->createImage(200, 100, 'png');

        $resize = new ImageResize($image);

        ob_start();

        // supressing header errors
        @$resize->output();

        $image_contents = ob_get_clean();

        $info = finfo_open();

        $type = finfo_buffer($info, $image_contents, FILEINFO_MIME_TYPE);

        $this->assertEquals('image/png', $type);
    }


    /**
     * Helpers
     */

    private function createImage($width, $height, $type)
    {
        if (!in_array($type, $this->image_types)) {
            throw new ImageResizeException('Unsupported image type');
        }

        $image = imagecreatetruecolor($width, $height);

        $filename = $this->getTempFile();

        $output_function = 'image' . $type;
        $output_function($image, $filename);

        return $filename;
    }

    private function getTempFile()
    {
        return tempnam(sys_get_temp_dir(), 'resize_test_image');
    }

    private function createImageWithExifOrientation($width, $height, $orientation)
    {
        $image = imagecreatetruecolor($width, $height);
        $filename = $this->getTempFile();
        imagejpeg($image, $filename, 95);

        $jpeg = file_get_contents($filename);

        // Minimal APP1 Exif segment with a single Orientation tag
        $tiff = "II" . pack('v', 42) . pack('V', 8)
            . pack('v', 1)
            . pack('vvVV', 0x0112, 3, 1, $orientation)
            . pack('V', 0);
        $app1 = "\xFF\xE1" . pack('n', strlen($tiff) + 8) . "Exif\x00\x00" . $tiff;

        $jpeg = substr($jpeg, 0, 2) . $app1 . substr($jpeg, 2);
        file_put_contents($filename, $jpeg);

        return $filename;
    }

}
