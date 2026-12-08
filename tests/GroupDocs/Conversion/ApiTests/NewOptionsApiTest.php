<?php
/*
 * --------------------------------------------------------------------------------------------------------------------
 * <copyright company="Aspose Pty Ltd" file="NewOptionsApiTest.php">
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
namespace GroupDocs\Conversion\ApiTests;

use GroupDocs\Conversion\ApiException;
use GroupDocs\Conversion\Model;
use GroupDocs\Conversion\Model\Requests;
use PHPUnit\Framework\Attributes\DataProvider;

require_once "BaseApiTestCase.php";

/*
 * Options added in GroupDocs.Conversion Cloud v26.12
 */
class NewOptionsApiTest extends BaseApiTestCase
{
    private const OUTPUT_FOLDER = "converted/new-options";

    public static function tearDownAfterClass(): void
    {
        try {
            $request = new Requests\deleteFolderRequest(self::OUTPUT_FOLDER, null, true);
            self::$folderApi->deleteFolder($request);
        } catch (ApiException $ex) {
            // nothing to clean up
        }
    }

    public static function docLangFormats()
    {
        return [["dclg"], ["dclx"]];
    }

    #[DataProvider('docLangFormats')]
    public function testConvertToDocLang($format)
    {
        $convertOptions = new Model\DocLangConvertOptions();
        $convertOptions->setIncludeLocations(true);

        $result = $this->convert(Internal\TestFiles::getFileOnePageDocx()->getPath(), $format,
            self::OUTPUT_FOLDER . "/" . $format, null, $convertOptions);

        $this->assertEquals("one-page." . $format, $result[0]->getName());
        $this->assertGreaterThan(0, $result[0]->getSize());
    }

    public static function fromDocLangConversions()
    {
        return [["dclg", "pdf"], ["dclg", "md"], ["dclx", "docx"]];
    }

    #[DataProvider('fromDocLangConversions')]
    public function testConvertFromDocLang($docLang, $format)
    {
        $docLangResult = $this->convert(Internal\TestFiles::getFileOnePageDocx()->getPath(), $docLang,
            self::OUTPUT_FOLDER . "/" . $docLang);

        $back = $this->convert($docLangResult[0]->getPath(), $format,
            self::OUTPUT_FOLDER . "/" . $docLang . "-" . $format, new Model\DocLangLoadOptions());

        $this->assertGreaterThan(0, $back[0]->getSize());
        $this->assertStringEndsWith("." . $format, $back[0]->getName());
    }

    public function testDocLangPageImagesAddedToDclxArchive()
    {
        $filePath = Internal\TestFiles::getFileOnePageDocx()->getPath();
        $plain = $this->convert($filePath, "dclx", self::OUTPUT_FOLDER . "/dclx-plain");

        $convertOptions = new Model\DocLangConvertOptions();
        $convertOptions->setIncludePageImages(true);
        $withImages = $this->convert($filePath, "dclx", self::OUTPUT_FOLDER . "/dclx-images", null, $convertOptions);

        $this->assertGreaterThan($plain[0]->getSize(), $withImages[0]->getSize());
    }

    public function testDocLangPageImagesRejectedForDclg()
    {
        $convertOptions = new Model\DocLangConvertOptions();
        $convertOptions->setIncludePageImages(true);

        $this->assertBadRequest(Internal\TestFiles::getFileOnePageDocx()->getPath(), "dclg",
            self::OUTPUT_FOLDER . "/dclg-invalid", null, $convertOptions);
    }

    public function testMarkdownImagesStoredAsSeparateFiles()
    {
        $convertOptions = new Model\WordProcessingConvertOptions();
        $convertOptions->setMarkdownOptions(new Model\MarkdownConvertOptions(["exportImagesAsBase64" => false]));

        $result = $this->convert(Internal\TestFiles::getFileOnePageDocx()->getPath(), "md",
            self::OUTPUT_FOLDER . "/md-images", null, $convertOptions);

        $this->assertEquals("one-page.md", $result[0]->getName());
        $this->assertGreaterThan(1, count($result), "No image files returned");

        $markdown = $this->downloadText($result[0]->getPath());
        $this->assertStringNotContainsString("data:image", $markdown);
        foreach (array_slice($result, 1) as $image) {
            $this->assertMatchesRegularExpression('/^one-page-image\d+\.\w+$/', $image->getName());
            $this->assertStringContainsString($image->getName(), $markdown);
        }
    }

    public function testMarkdownImagesEmbeddedAsBase64()
    {
        $convertOptions = new Model\WordProcessingConvertOptions();
        $convertOptions->setMarkdownOptions(new Model\MarkdownConvertOptions(["exportImagesAsBase64" => true]));

        $result = $this->convert(Internal\TestFiles::getFileOnePageDocx()->getPath(), "md",
            self::OUTPUT_FOLDER . "/md-base64", null, $convertOptions);

        $this->assertCount(1, $result);
        $this->assertStringContainsString("data:image", $this->downloadText($result[0]->getPath()));
    }

    public function testEmailAttachmentsMergedIntoOnePdf()
    {
        $loadOptions = new Model\EmailLoadOptions();
        $loadOptions->setMergeAttachments(true);
        $loadOptions->setPageLayout(Model\EmailLoadOptions::PAGE_LAYOUT_SCALE_TO_PAGE_WIDTH);

        $result = $this->convert(Internal\TestFiles::getFileEmailWithAttachments()->getPath(), "pdf",
            self::OUTPUT_FOLDER . "/email-merged", $loadOptions);

        $this->assertCount(1, $result);
        $this->assertEquals("with-attachments.pdf", $result[0]->getName());
    }

    public function testEmailMergeAttachmentsRejectedForDocx()
    {
        $loadOptions = new Model\EmailLoadOptions();
        $loadOptions->setMergeAttachments(true);

        $this->assertBadRequest(Internal\TestFiles::getFileEmailWithAttachments()->getPath(), "docx",
            self::OUTPUT_FOLDER . "/email-merged-invalid", $loadOptions);
    }

    public function testPresentationSlideShowProducesOneSelfContainedPage()
    {
        $convertOptions = new Model\WebConvertOptions();
        $convertOptions->setSlideShow(true);

        $result = $this->convert(Internal\TestFiles::getFilePptxWithNotes()->getPath(), "html",
            self::OUTPUT_FOLDER . "/slideshow", null, $convertOptions);

        $this->assertCount(1, $result);
        $this->assertStringContainsString("<script", strtolower($this->downloadText($result[0]->getPath())));
    }

    public function testPresentationSlideShowRejectedWithUsePdf()
    {
        $convertOptions = new Model\WebConvertOptions();
        $convertOptions->setSlideShow(true);
        $convertOptions->setUsePdf(true);

        $this->assertBadRequest(Internal\TestFiles::getFilePptxWithNotes()->getPath(), "html",
            self::OUTPUT_FOLDER . "/slideshow-invalid", null, $convertOptions);
    }

    public function testCadLayoutScopeLimitsOutput()
    {
        $model = $this->convertCadScope(Model\CadLoadOptions::LAYOUT_SCOPE_MODEL);
        $both = $this->convertCadScope(Model\CadLoadOptions::LAYOUT_SCOPE_BOTH);

        $this->assertLessThan($both->getSize(), $model->getSize());
    }

    public function testSvgLoadOptionsApplied()
    {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="100" height="50">'
            . '<rect width="100" height="50" fill="red"/></svg>';
        $svgPath = tempnam(sys_get_temp_dir(), "svg");
        file_put_contents($svgPath, $svg);

        try {
            $loadOptions = new Model\SvgLoadOptions();
            $loadOptions->setFormat("svg");
            $loadOptions->setMinimumWidth(1600);
            $loadOptions->setMinimumHeight(800);
            $loadOptions->setSkipExternalResources(true);

            $request = new Requests\ConvertDocumentDirectRequest("png", $svgPath, null, null, $loadOptions);
            $result = self::$convertApi->convertDocumentDirect($request);
        } finally {
            unlink($svgPath);
        }

        $png = file_get_contents($result->getPathname());
        $this->assertEquals("PNG", substr($png, 1, 3));
        // IHDR starts at byte 16: width is a big-endian 32-bit integer.
        $width = unpack("N", substr($png, 16, 4))[1];
        $this->assertGreaterThanOrEqual(1600, $width, "PNG width is " . $width);
    }

    private function convertCadScope($scope)
    {
        $loadOptions = new Model\CadLoadOptions();
        $loadOptions->setLayoutScope($scope);

        $result = $this->convert(Internal\TestFiles::getFileDwgThreeLayouts()->getPath(), "pdf",
            self::OUTPUT_FOLDER . "/cad-" . $scope, $loadOptions);

        $this->assertCount(1, $result);
        return $result[0];
    }

    private function convert($filePath, $format, $outputPath, $loadOptions = null, $convertOptions = null)
    {
        $settings = new Model\ConvertSettings();
        $settings->setFilePath($filePath);
        $settings->setFormat($format);
        $settings->setOutputPath($outputPath);
        $settings->setLoadOptions($loadOptions);
        $settings->setConvertOptions($convertOptions);

        $result = self::$convertApi->convertDocument(new Requests\ConvertDocumentRequest($settings));

        $this->assertNotEmpty($result, $filePath . " -> " . $format);
        return $result;
    }

    /*
     * Invalid options are answered with HTTP 400 and an error message.
     */
    private function assertBadRequest($filePath, $format, $outputPath, $loadOptions = null, $convertOptions = null)
    {
        try {
            $this->convert($filePath, $format, $outputPath, $loadOptions, $convertOptions);
        } catch (ApiException $ex) {
            $this->assertEquals(400, $ex->getCode(), $ex->getMessage());
            $this->assertNotEmpty($ex->getMessage());
            return;
        }
        $this->fail("Expected the request to be rejected");
    }

    private function downloadText($path)
    {
        $file = self::$fileApi->downloadFile(new Requests\downloadFileRequest($path));
        return file_get_contents($file->getPathname());
    }
}
