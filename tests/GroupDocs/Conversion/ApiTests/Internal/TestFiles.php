<?php

/*
 * --------------------------------------------------------------------------------------------------------------------
 * <copyright company="Aspose Pty Ltd" file="TestFiles.php">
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

namespace GroupDocs\Conversion\ApiTests\Internal;

require_once "TestFile.php";

 /*
 * Describes file for tests.
 */
class TestFiles
{
    public static function getFileOnePageDocx()
    {
        $file = new TestFile();
        $file->fileName = "one-page.docx";
        $file->folder = "WordProcessing/";
        return $file;
    }

    public static function getFileNotExist()
    {
        $file = new TestFile();
        $file->fileName = "NotExist.docx";
        $file->folder = "some-folder/";
        return $file;
    }

    public static function getFilePasswordProtectedDocx()
    {
        $file = new TestFile();
        $file->fileName = "password-protected.docx";
        $file->folder = "WordProcessing/";
        $file->password = "password";
        return $file;
    }    

    public static function getFileFourPagesDocx()
    {
        $file = new TestFile();
        $file->fileName = "four-pages.docx";
        $file->folder = "WordProcessing/";
        return $file;
    }

    public static function getFileEmailWithAttachments()
    {
        $file = new TestFile();
        $file->fileName = "with-attachments.msg";
        $file->folder = "Email/";
        return $file;
    }

    public static function getFilePptxWithNotes()
    {
        $file = new TestFile();
        $file->fileName = "with-notes.pptx";
        $file->folder = "Presentation/";
        return $file;
    }

    public static function getFileDwgThreeLayouts()
    {
        $file = new TestFile();
        $file->fileName = "three-layouts-with-layers.dwg";
        $file->folder = "Cad/";
        return $file;
    }

    public static function getTestFilesList()
    {
        return array(
            self::getFileOnePageDocx(),
            self::getFilePasswordProtectedDocx(),
            self::getFileFourPagesDocx(),
            self::getFileEmailWithAttachments(),
            self::getFilePptxWithNotes(),
            self::getFileDwgThreeLayouts()
        );
    }
}
