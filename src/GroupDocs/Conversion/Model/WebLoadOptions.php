<?php
/*
 * --------------------------------------------------------------------------------------------------------------------
 * <copyright company="Aspose Pty Ltd" file="WebLoadOptions.php">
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
 * WebLoadOptions
 *
 * @description Html document load options
 */
class WebLoadOptions extends LoadOptions 
{
    const DISCRIMINATOR = null;

    /*
     * The original name of the model.
     *
     * @var string
     */
    protected static $swaggerModelName = "WebLoadOptions";

    /*
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var string[]
     */
    protected static $swaggerTypes = [
        'pageNumbering' => 'bool',
        'basePath' => 'string',
        'encoding' => 'string',
        'skipExternalResources' => 'bool',
        'usePdf' => 'bool',
        'renderingMode' => 'string',
        'zoom' => 'int',
        'pageLayout' => 'string',
        'customCssStyle' => 'string'
    ];

    /*
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var string[]
     */
    protected static $swaggerFormats = [
        'pageNumbering' => null,
        'basePath' => null,
        'encoding' => null,
        'skipExternalResources' => null,
        'usePdf' => null,
        'renderingMode' => null,
        'zoom' => 'int32',
        'pageLayout' => null,
        'customCssStyle' => null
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
        'pageNumbering' => 'PageNumbering',
        'basePath' => 'BasePath',
        'encoding' => 'Encoding',
        'skipExternalResources' => 'SkipExternalResources',
        'usePdf' => 'UsePdf',
        'renderingMode' => 'RenderingMode',
        'zoom' => 'Zoom',
        'pageLayout' => 'PageLayout',
        'customCssStyle' => 'CustomCssStyle'
    ];

    /*
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'pageNumbering' => 'setPageNumbering',
        'basePath' => 'setBasePath',
        'encoding' => 'setEncoding',
        'skipExternalResources' => 'setSkipExternalResources',
        'usePdf' => 'setUsePdf',
        'renderingMode' => 'setRenderingMode',
        'zoom' => 'setZoom',
        'pageLayout' => 'setPageLayout',
        'customCssStyle' => 'setCustomCssStyle'
    ];

    /*
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'pageNumbering' => 'getPageNumbering',
        'basePath' => 'getBasePath',
        'encoding' => 'getEncoding',
        'skipExternalResources' => 'getSkipExternalResources',
        'usePdf' => 'getUsePdf',
        'renderingMode' => 'getRenderingMode',
        'zoom' => 'getZoom',
        'pageLayout' => 'getPageLayout',
        'customCssStyle' => 'getCustomCssStyle'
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

    const RENDERING_MODE_FLOW = 'Flow';
    const RENDERING_MODE_ABSOLUTE_POSITIONING = 'AbsolutePositioning';
    const PAGE_LAYOUT_NONE = 'None';
    const PAGE_LAYOUT_SCALE_TO_PAGE_WIDTH = 'ScaleToPageWidth';
    const PAGE_LAYOUT_SCALE_TO_PAGE_HEIGHT = 'ScaleToPageHeight';
    

    
    /*
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getRenderingModeAllowableValues()
    {
        return [
            self::RENDERING_MODE_FLOW,
            self::RENDERING_MODE_ABSOLUTE_POSITIONING,
        ];
    }
    
    /*
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getPageLayoutAllowableValues()
    {
        return [
            self::PAGE_LAYOUT_NONE,
            self::PAGE_LAYOUT_SCALE_TO_PAGE_WIDTH,
            self::PAGE_LAYOUT_SCALE_TO_PAGE_HEIGHT,
        ];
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

        $this->container['pageNumbering'] = isset($data['pageNumbering']) ? $data['pageNumbering'] : null;
        $this->container['basePath'] = isset($data['basePath']) ? $data['basePath'] : null;
        $this->container['encoding'] = isset($data['encoding']) ? $data['encoding'] : null;
        $this->container['skipExternalResources'] = isset($data['skipExternalResources']) ? $data['skipExternalResources'] : null;
        $this->container['usePdf'] = isset($data['usePdf']) ? $data['usePdf'] : null;
        $this->container['renderingMode'] = isset($data['renderingMode']) ? $data['renderingMode'] : null;
        $this->container['zoom'] = isset($data['zoom']) ? $data['zoom'] : null;
        $this->container['pageLayout'] = isset($data['pageLayout']) ? $data['pageLayout'] : null;
        $this->container['customCssStyle'] = isset($data['customCssStyle']) ? $data['customCssStyle'] : null;
    }

    /*
     * Show all the invalid properties with reasons.
     *
     * @return array invalid properties with reasons
     */
    public function listInvalidProperties()
    {
        $invalidProperties = parent::listInvalidProperties();

        if ($this->container['pageNumbering'] === null) {
            $invalidProperties[] = "'pageNumbering' can't be null";
        }
        if ($this->container['skipExternalResources'] === null) {
            $invalidProperties[] = "'skipExternalResources' can't be null";
        }
        if ($this->container['usePdf'] === null) {
            $invalidProperties[] = "'usePdf' can't be null";
        }
        if ($this->container['renderingMode'] === null) {
            $invalidProperties[] = "'renderingMode' can't be null";
        }
        $allowedValues = $this->getRenderingModeAllowableValues();
        if (!in_array($this->container['renderingMode'], $allowedValues)) {
            $invalidProperties[] = sprintf(
                "invalid value for 'renderingMode', must be one of '%s'",
                implode("', '", $allowedValues)
            );
        }

        if ($this->container['zoom'] === null) {
            $invalidProperties[] = "'zoom' can't be null";
        }
        if ($this->container['pageLayout'] === null) {
            $invalidProperties[] = "'pageLayout' can't be null";
        }
        $allowedValues = $this->getPageLayoutAllowableValues();
        if (!in_array($this->container['pageLayout'], $allowedValues)) {
            $invalidProperties[] = sprintf(
                "invalid value for 'pageLayout', must be one of '%s'",
                implode("', '", $allowedValues)
            );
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

        if ($this->container['pageNumbering'] === null) {
            return false;
        }
        if ($this->container['skipExternalResources'] === null) {
            return false;
        }
        if ($this->container['usePdf'] === null) {
            return false;
        }
        if ($this->container['renderingMode'] === null) {
            return false;
        }
        $allowedValues = $this->getRenderingModeAllowableValues();
        if (!in_array($this->container['renderingMode'], $allowedValues)) {
            return false;
        }
        if ($this->container['zoom'] === null) {
            return false;
        }
        if ($this->container['pageLayout'] === null) {
            return false;
        }
        $allowedValues = $this->getPageLayoutAllowableValues();
        if (!in_array($this->container['pageLayout'], $allowedValues)) {
            return false;
        }
        return true;
    }


    /*
     * Gets pageNumbering
     *
     * @return bool
     */
    public function getPageNumbering()
    {
        return $this->container['pageNumbering'];
    }

    /*
     * Sets pageNumbering
     *
     * @param bool $pageNumbering Enable or disable generation of page numbering in converted document. Default: false
     *
     * @return $this
     */
    public function setPageNumbering($pageNumbering)
    {
        $this->container['pageNumbering'] = $pageNumbering;

        return $this;
    }

    /*
     * Gets basePath
     *
     * @return string
     */
    public function getBasePath()
    {
        return $this->container['basePath'];
    }

    /*
     * Sets basePath
     *
     * @param string $basePath The base path/url for the html
     *
     * @return $this
     */
    public function setBasePath($basePath)
    {
        $this->container['basePath'] = $basePath;

        return $this;
    }

    /*
     * Gets encoding
     *
     * @return string
     */
    public function getEncoding()
    {
        return $this->container['encoding'];
    }

    /*
     * Sets encoding
     *
     * @param string $encoding Get or sets the encoding to be used when loading the web document. If the property is null the encoding will be determined from document character set attribute
     *
     * @return $this
     */
    public function setEncoding($encoding)
    {
        $this->container['encoding'] = $encoding;

        return $this;
    }

    /*
     * Gets skipExternalResources
     *
     * @return bool
     */
    public function getSkipExternalResources()
    {
        return $this->container['skipExternalResources'];
    }

    /*
     * Sets skipExternalResources
     *
     * @param bool $skipExternalResources If true, external resources (remote URLs) referenced by the document are not loaded. Default: true in GroupDocs Cloud, false in the self-hosted service. Local files are never loaded, and remote resources only from public addresses.
     *
     * @return $this
     */
    public function setSkipExternalResources($skipExternalResources)
    {
        $this->container['skipExternalResources'] = $skipExternalResources;

        return $this;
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
     * @param bool $usePdf Use pdf for the conversion. Default: false
     *
     * @return $this
     */
    public function setUsePdf($usePdf)
    {
        $this->container['usePdf'] = $usePdf;

        return $this;
    }

    /*
     * Gets renderingMode
     *
     * @return string
     */
    public function getRenderingMode()
    {
        return $this->container['renderingMode'];
    }

    /*
     * Sets renderingMode
     *
     * @param string $renderingMode Controls how HTML content is rendered. Default: AbsolutePositioning
     *
     * @return $this
     */
    public function setRenderingMode($renderingMode)
    {
        $allowedValues = $this->getRenderingModeAllowableValues();
        if ((!is_numeric($renderingMode) && !in_array($renderingMode, $allowedValues)) || (is_numeric($renderingMode) && !in_array($allowedValues[$renderingMode], $allowedValues))) {
            throw new \InvalidArgumentException(sprintf("Invalid value for 'renderingMode', must be one of '%s'", implode("', '", $allowedValues)));
        }
			
        $this->container['renderingMode'] = $renderingMode;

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
     * @param int $zoom zoom
     *
     * @return $this
     */
    public function setZoom($zoom)
    {
        $this->container['zoom'] = $zoom;

        return $this;
    }

    /*
     * Gets pageLayout
     *
     * @return string
     */
    public function getPageLayout()
    {
        return $this->container['pageLayout'];
    }

    /*
     * Sets pageLayout
     *
     * @param string $pageLayout Specifies the page layout options when loading web documents
     *
     * @return $this
     */
    public function setPageLayout($pageLayout)
    {
        $allowedValues = $this->getPageLayoutAllowableValues();
        if ((!is_numeric($pageLayout) && !in_array($pageLayout, $allowedValues)) || (is_numeric($pageLayout) && !in_array($allowedValues[$pageLayout], $allowedValues))) {
            throw new \InvalidArgumentException(sprintf("Invalid value for 'pageLayout', must be one of '%s'", implode("', '", $allowedValues)));
        }
			
        $this->container['pageLayout'] = $pageLayout;

        return $this;
    }

    /*
     * Gets customCssStyle
     *
     * @return string
     */
    public function getCustomCssStyle()
    {
        return $this->container['customCssStyle'];
    }

    /*
     * Sets customCssStyle
     *
     * @param string $customCssStyle customCssStyle
     *
     * @return $this
     */
    public function setCustomCssStyle($customCssStyle)
    {
        $this->container['customCssStyle'] = $customCssStyle;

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


