<?php

namespace AppBundle\Document;

use Doctrine\ODM\MongoDB\Mapping\Annotations as MongoDB;
use AppBundle\Document\Etablissement;

/**
 * @MongoDB\EmbeddedDocument
 */
class PlanEtage {

    /**
     * @MongoDB\Field(type="string")
     */
    protected $label;

    /**
     * @MongoDB\Field(type="collection")
     */
    protected $bounds;

    /**
     * @MongoDB\ReferenceOne(targetDocument="Attachement")
     */
    protected $image;


    /**
     * Set label
     *
     * @param string $label
     * @return self
     */
    public function setLabel($label) {
        $this->label = $label;
        return $this;
    }

    /**
     * Get label
     *
     * @return string $label
     */
    public function getLabel() {
        return $this->label;
    }

    /**
     * Set bounds
     *
     * @param array $bounds
     * @return self
     */
    public function setBounds($bounds) {
        $this->bounds = $bounds;
        return $this;
    }

    /**
     * Get bounds
     *
     * @return array $bounds
     */
    public function getBounds() {
        return $this->bounds;
    }

    /**
     * Set image
     *
     * @param \AppBundle\Document\Attachement $image
     * @return $this
     */
    public function setImage(\AppBundle\Document\Attachement $image)
    {
        $this->image = $image;
        return $this;
    }

    /**
     * Get image
     *
     * @return AppBundle\Document\Attachement $image
     */
    public function getImage()
    {
        return $this->image;
    }

}
