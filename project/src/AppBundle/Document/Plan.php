<?php

namespace AppBundle\Document;

use Doctrine\ODM\MongoDB\Mapping\Annotations as MongoDB;
use Doctrine\ODM\MongoDB\Mapping\Annotations\HasLifecycleCallbacks;
use Doctrine\Common\Collections\ArrayCollection;

/**
 * @MongoDB\Document(repositoryClass="AppBundle\Repository\PlanRepository") @HasLifecycleCallbacks
 *
 */
class Plan {

    /**
     * @MongoDB\Id(strategy="CUSTOM", type="string", options={"class"="AppBundle\Document\Id\PlanGenerator"})
     */
    protected $id;

    /**
     * @MongoDB\Field(type="date")
     */
    protected $dateCreation;

    /**
     * @MongoDB\Field(type="string")
     */
    protected $etablissement;

    /**
    * @MongoDB\Field(type="string")
    */
    protected $identifiant;

    /**
     * @MongoDB\EmbedMany(targetDocument="PlanEtage")
     */
    protected $etages;


    public function __construct() {
        $this->etages = new ArrayCollection();
    }

    /**
     * Add etage
     *
     * @param \AppBundle\Document\Attachement $image
     * @param array $datasEtage
     */
    public function addEtage(\AppBundle\Document\Attachement $image, $datasEtage) {
        $etage = new PlanEtage();
        $etage->setLabel($datasEtage['label']);
        $etage->setBounds($datasEtage['bounds']);
        $etage->setImage($image);
        $this->etages[] = $etage;
    }

    /**
     * Get etages
     *
     * @return \Doctrine\Common\Collections\Collection $etages
     * @return self
     */
    public function getEtages() {
        return $this->etages;
    }

    public function cleanEtages() {
        $this->etages = new ArrayCollection();
    }

    /**
     * Set dateCreation
     *
     * @param date $dateCreation
     * @return self
     */
    public function setDateCreation($dateCreation) {
        $this->dateCreation = $dateCreation;
        return $this;
    }

    /**
     * Get dateCreation
     *
     * @return date $dateCreation
     */
    public function getDateCreation() {
        return $this->dateCreation;
    }

    /**
     * Set etablissement
     *
     * @param AppBundle\Document\Etablissement $etablissement
     * @return $this
     */
    public function setEtablissement(\AppBundle\Document\Etablissement $etablissement)
    {
        $this->etablissement = $etablissement->getId();
        return $this;
    }

    /**
     * Get etablissement
     *
     * @return AppBundle\Document\Etablissement $etablissement
     */
    public function getEtablissement()
    {
        return $this->etablissement;
    }

    public function __toString() {
        return $this->getNom();
    }

    /**
     * Set identifiant
     *
     * @param string $identifiant
     * @return self
     */
    public function setIdentifiant($identifiant) {
        $this->identifiant = $identifiant;
        return $this;
    }

    /**
     * Get identifiant
     *
     * @return string $identifiant
     */
    public function getIdentifiant() {
        return $this->identifiant;
    }

    /**
    * Get _id
    *
    */
    public function getId() {
        return $this->id;
    }

}
