<?php
/*
 * --------------------------------------------------------------------------------------------------------------------
 * <copyright company="Aspose Pty Ltd" file="WebConvertOptions.php">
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

namespace GroupDocs\Conversion\Model;
use \GroupDocs\Conversion\ObjectSerializer;

/*
 * WebConvertOptions
 *
 * @description Options for to Html conversion
 */
class WebConvertOptions extends ConvertOptions 
{
    const DISCRIMINATOR = null;

    /*
     * The original name of the model.
     *
     * @var string
     */
    protected static $swaggerModelName = "WebConvertOptions";

    /*
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var string[]
     */
    protected static $swaggerTypes = [
        'usePdf' => 'bool',
        'fixedLayout' => 'bool',
        'fixedLayoutShowBorders' => 'bool',
        'zoom' => 'int',
        'slideShow' => 'bool'
    ];

    /*
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var string[]
     */
    protected static $swaggerFormats = [
        'usePdf' => null,
        'fixedLayout' => null,
        'fixedLayoutShowBorders' => null,
        'zoom' => 'int32',
        'slideShow' => null
    ];

    /*
     * Array of property to type mappings. Used for (de)serialization
     *
     * @return array
     */
    public static function swaggerTypes()
    {
        return self::$swaggerTypes + parent::swaggerTypes();
    }

    /*
     * Array of property to format mappings. Used for (de)serialization
     *
     * @return array
     */
    public static function swaggerFormats()
    {
        return self::$swaggerFormats + parent::swaggerFormats();
    }

    /*
     * Array of attributes where the key is the local name,
     * and the value is the original name
     *
     * @var string[]
     */
    protected static $attributeMap = [
        'usePdf' => 'UsePdf',
        'fixedLayout' => 'FixedLayout',
        'fixedLayoutShowBorders' => 'FixedLayoutShowBorders',
        'zoom' => 'Zoom',
        'slideShow' => 'SlideShow'
    ];

    /*
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'usePdf' => 'setUsePdf',
        'fixedLayout' => 'setFixedLayout',
        'fixedLayoutShowBorders' => 'setFixedLayoutShowBorders',
        'zoom' => 'setZoom',
        'slideShow' => 'setSlideShow'
    ];

    /*
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'usePdf' => 'getUsePdf',
        'fixedLayout' => 'getFixedLayout',
        'fixedLayoutShowBorders' => 'getFixedLayoutShowBorders',
        'zoom' => 'getZoom',
        'slideShow' => 'getSlideShow'
    ];

    /*
     * Array of attributes where the key is the local name,
     * and the value is the original name
     *
     * @return array
     */
    public static function attributeMap()
    {
        return parent::attributeMap() + self::$attributeMap;
    }

    /*
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @return array
     */
    public static function setters()
    {
        return parent::setters() + self::$setters;
    }

    /*
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @return array
     */
    public static function getters()
    {
        return parent::getters() + self::$getters;
    }

    /*
     * The original name of the model.
     *
     * @return string
     */
    public function getModelName()
    {
        return self::$swaggerModelName;
    }

    

    


    /*
     * Constructor
     *
     * @param mixed[] $data Associated array of property values
     *                      initializing the model
     */
    public function __construct(?array $data = null)
    {
        parent::__construct($data);

        $this->container['usePdf'] = isset($data['usePdf']) ? $data['usePdf'] : null;
        $this->container['fixedLayout'] = isset($data['fixedLayout']) ? $data['fixedLayout'] : null;
        $this->container['fixedLayoutShowBorders'] = isset($data['fixedLayoutShowBorders']) ? $data['fixedLayoutShowBorders'] : null;
        $this->container['zoom'] = isset($data['zoom']) ? $data['zoom'] : null;
        $this->container['slideShow'] = isset($data['slideShow']) ? $data['slideShow'] : null;
    }

    /*
     * Show all the invalid properties with reasons.
     *
     * @return array invalid properties with reasons
     */
    public function listInvalidProperties()
    {
        $invalidProperties = parent::listInvalidProperties();

        if ($this->container['usePdf'] === null) {
            $invalidProperties[] = "'usePdf' can't be null";
        }
        if ($this->container['fixedLayout'] === null) {
            $invalidProperties[] = "'fixedLayout' can't be null";
        }
        if ($this->container['fixedLayoutShowBorders'] === null) {
            $invalidProperties[] = "'fixedLayoutShowBorders' can't be null";
        }
        if ($this->container['zoom'] === null) {
            $invalidProperties[] = "'zoom' can't be null";
        }
        if ($this->container['slideShow'] === null) {
            $invalidProperties[] = "'slideShow' can't be null";
        }
        return $invalidProperties;
    }

    /*
     * Validate all the properties in the model
     * return true if all passed
     *
     * @return bool True if all properties are valid
     */
    public function valid()
    {
        if (!parent::valid()) {
            return false;
        }

        if ($this->container['usePdf'] === null) {
            return false;
        }
        if ($this->container['fixedLayout'] === null) {
            return false;
        }
        if ($this->container['fixedLayoutShowBorders'] === null) {
            return false;
        }
        if ($this->container['zoom'] === null) {
            return false;
        }
        if ($this->container['slideShow'] === null) {
            return false;
        }
        return true;
    }


    /*
     * Gets usePdf
     *
     * @return bool
     */
    public function getUsePdf()
    {
        return $this->container['usePdf'];
    }

    /*
     * Sets usePdf
     *
     * @param bool $usePdf If true, the input firstly is converted to PDF and after that to desired format
     *
     * @return $this
     */
    public function setUsePdf($usePdf)
    {
        $this->container['usePdf'] = $usePdf;

        return $this;
    }

    /*
     * Gets fixedLayout
     *
     * @return bool
     */
    public function getFixedLayout()
    {
        return $this->container['fixedLayout'];
    }

    /*
     * Sets fixedLayout
     *
     * @param bool $fixedLayout If true fixed layout will be used e.g. absolutely positioned html elements Default:  true
     *
     * @return $this
     */
    public function setFixedLayout($fixedLayout)
    {
        $this->container['fixedLayout'] = $fixedLayout;

        return $this;
    }

    /*
     * Gets fixedLayoutShowBorders
     *
     * @return bool
     */
    public function getFixedLayoutShowBorders()
    {
        return $this->container['fixedLayoutShowBorders'];
    }

    /*
     * Sets fixedLayoutShowBorders
     *
     * @param bool $fixedLayoutShowBorders Show page borders when converting to fixed layout. Default is True
     *
     * @return $this
     */
    public function setFixedLayoutShowBorders($fixedLayoutShowBorders)
    {
        $this->container['fixedLayoutShowBorders'] = $fixedLayoutShowBorders;

        return $this;
    }

    /*
     * Gets zoom
     *
     * @return int
     */
    public function getZoom()
    {
        return $this->container['zoom'];
    }

    /*
     * Sets zoom
     *
     * @param int $zoom Specifies the zoom level in percentage. Default is 100.
     *
     * @return $this
     */
    public function setZoom($zoom)
    {
        $this->container['zoom'] = $zoom;

        return $this;
    }

    /*
     * Gets slideShow
     *
     * @return bool
     */
    public function getSlideShow()
    {
        return $this->container['slideShow'];
    }

    /*
     * Sets slideShow
     *
     * @param bool $slideShow Converts a presentation into a single self-contained HTML slideshow with slide transitions and animations, instead of a static page. Applies only to presentation sources and is ignored for every other conversion. The page loads its two slideshow scripts from a CDN. Cannot be combined with UsePdf, MHT/MHTML targets, a watermark or a Zoom other than 100. Default: false
     *
     * @return $this
     */
    public function setSlideShow($slideShow)
    {
        $this->container['slideShow'] = $slideShow;

        return $this;
    }
    /*
     * Returns true if offset exists. False otherwise.
     *
     * @param integer $offset Offset
     *
     * @return boolean
     */
    public function offsetExists(mixed $offset): bool
    {
        return isset($this->container[$offset]);
    }

    /*
     * Gets offset.
     *
     * @param integer $offset Offset
     *
     * @return mixed
     */
    public function offsetGet(mixed $offset): mixed
    {
        return isset($this->container[$offset]) ? $this->container[$offset] : null;
    }

    /*
     * Sets value based on offset.
     *
     * @param integer $offset Offset
     * @param mixed   $value  Value to be set
     *
     * @return void
     */
    public function offsetSet(mixed $offset, mixed $value): void
    {
        if (is_null($offset)) {
            $this->container[] = $value;
        } else {
            $this->container[$offset] = $value;
        }
    }

    /*
     * Unsets offset.
     *
     * @param integer $offset Offset
     *
     * @return void
     */
    public function offsetUnset(mixed $offset): void
    {
        unset($this->container[$offset]);
    }

    /*
     * Gets the string presentation of the object
     *
     * @return string
     */
    public function __toString()
    {
        if (defined('JSON_PRETTY_PRINT')) { // use JSON pretty print
            return json_encode(
                ObjectSerializer::sanitizeForSerialization($this),
                JSON_PRETTY_PRINT
            );
        }

        return json_encode(ObjectSerializer::sanitizeForSerialization($this));
    }
}


