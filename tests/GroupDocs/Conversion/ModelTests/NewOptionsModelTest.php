<?php
/*
 * --------------------------------------------------------------------------------------------------------------------
 * <copyright company="Aspose Pty Ltd" file="NewOptionsModelTest.php">
 *   Copyright (c) Aspose Pty Ltd
 * </copyright>
 * <summary>
 *   Permission is hereby granted, free of charge, to any person obtaining a copy
 *  of this software and associated documentation files (the "Software"), to deal
 *  in the Software without restriction, including without limitation the rights
 *  to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 *  copies of the Software, and to permit persons to whom the Software is
 *  furnished to do so, subject to the following conditions:
 *
 *  The above copyright notice and this permission notice shall be included in all
 *  copies or substantial portions of the Software.
 *
 *  THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
 *  IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
 *  FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
 *  AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
 *  LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
 *  OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
 *  SOFTWARE.
 * </summary>
 * --------------------------------------------------------------------------------------------------------------------
 */
namespace GroupDocs\Conversion\ModelTests;

use GroupDocs\Conversion\Model;
use GroupDocs\Conversion\ObjectSerializer;
use PHPUnit\Framework\TestCase;

/*
 * Offline tests (no cloud connection needed) for the options added in GroupDocs.Conversion Cloud v26.12.
 */
class NewOptionsModelTest extends TestCase
{
    public function testConvertSettingsSerialization()
    {
        $settings = new Model\ConvertSettings();
        $settings->setFilePath("a.dwg");
        $settings->setFormat("html");
        $settings->setLoadOptions(new Model\CadLoadOptions(["layoutScope" => Model\CadLoadOptions::LAYOUT_SCOPE_LAYOUTS]));
        $settings->setConvertOptions(new Model\WebConvertOptions(["slideShow" => true]));

        $json = self::toArray($settings);

        $this->assertSame("Layouts", $json["LoadOptions"]["LayoutScope"]);
        $this->assertTrue($json["ConvertOptions"]["SlideShow"]);
    }

    public function testSkipExternalResourcesSerialization()
    {
        $this->assertFalse(self::toArray(new Model\FinanceLoadOptions(["skipExternalResources" => false]))["SkipExternalResources"]);
        $this->assertFalse(self::toArray(new Model\ThreeDLoadOptions(["skipExternalResources" => false]))["SkipExternalResources"]);
    }

    public function testEmailLoadOptionsSerialization()
    {
        $json = self::toArray(new Model\EmailLoadOptions([
            "mergeAttachments" => true,
            "pageLayout" => Model\EmailLoadOptions::PAGE_LAYOUT_SCALE_TO_PAGE_HEIGHT,
        ]));

        $this->assertTrue($json["MergeAttachments"]);
        $this->assertSame("ScaleToPageHeight", $json["PageLayout"]);
    }

    public function testMarkdownOptionsSerialization()
    {
        $options = new Model\WordProcessingConvertOptions();
        $options->setMarkdownOptions(new Model\MarkdownConvertOptions(["exportImagesAsBase64" => false]));

        $this->assertSame(["ExportImagesAsBase64" => false], self::toArray($options)["MarkdownOptions"]);
    }

    public function testDocLangConvertOptionsSerialization()
    {
        $options = new Model\DocLangConvertOptions(["includeLocations" => false, "includePageImages" => true]);

        $json = self::toArray($options);

        $this->assertInstanceOf(Model\ConvertOptions::class, $options);
        $this->assertFalse($json["IncludeLocations"]);
        $this->assertTrue($json["IncludePageImages"]);
    }

    public function testSvgLoadOptionsSerialization()
    {
        $options = new Model\SvgLoadOptions(["minimumWidth" => 10, "cropToContentBounds" => true]);

        $json = self::toArray($options);

        $this->assertInstanceOf(Model\LoadOptions::class, $options);
        $this->assertSame(10, $json["MinimumWidth"]);
        $this->assertTrue($json["CropToContentBounds"]);
    }

    public function testDeserializationResolvesNewLoadOptions()
    {
        $email = ObjectSerializer::deserialize(
            json_decode('{"Type": "EmailLoadOptions", "pageLayout": "ScaleToPageWidth", "mergeAttachments": true}'),
            '\GroupDocs\Conversion\Model\LoadOptions');
        $this->assertInstanceOf(Model\EmailLoadOptions::class, $email);
        $this->assertSame(Model\EmailLoadOptions::PAGE_LAYOUT_SCALE_TO_PAGE_WIDTH, $email->getPageLayout());
        $this->assertTrue($email->getMergeAttachments());

        $docLang = ObjectSerializer::deserialize(json_decode('{"Type": "DocLangLoadOptions"}'),
            '\GroupDocs\Conversion\Model\LoadOptions');
        $this->assertInstanceOf(Model\DocLangLoadOptions::class, $docLang);

        $svg = ObjectSerializer::deserialize(json_decode('{"Type": "SvgLoadOptions", "minimumHeight": 600}'),
            '\GroupDocs\Conversion\Model\LoadOptions');
        $this->assertInstanceOf(Model\SvgLoadOptions::class, $svg);
        $this->assertSame(600, $svg->getMinimumHeight());
    }

    public function testInvalidEnumValueRejected()
    {
        $this->expectException(\InvalidArgumentException::class);

        (new Model\CadLoadOptions())->setLayoutScope("Paper");
    }

    private static function toArray($model)
    {
        return json_decode(json_encode(ObjectSerializer::sanitizeForSerialization($model)), true);
    }
}
