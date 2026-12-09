<?php

namespace AppBundle\Manager;

use Doctrine\ODM\MongoDB\DocumentManager as DocumentManager;

class PlanManager {

    protected $dm;

    function __construct(DocumentManager $dm) {
        $this->dm = $dm;
    }

    public function getRepository() {

        return $this->dm->getRepository('AppBundle:Plan');
    }

    public function getLastPlan($etablissementId) {
        return $this->getRepository()->findLast($etablissementId);
    }

}
