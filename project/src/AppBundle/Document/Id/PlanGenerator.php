<?php

namespace AppBundle\Document\Id;

use Doctrine\ODM\MongoDB\Id\AbstractIdGenerator;
use Doctrine\ODM\MongoDB\DocumentManager;
use AppBundle\Document\Plan;

class PlanGenerator extends AbstractIdGenerator
{
    public function generate(DocumentManager $dm, $document)
    {
        $className = get_class($document);
        $db = $dm->getDocumentDatabase($className);

        $query = array('_id' => $document->getEtablissement());

        $command = array();
        $command['findandmodify'] = "Etablissement";
        $command['query'] = $query;
        $command['upsert'] = true;
        $command['new'] = true;
        $result = $db->command($command);

        $document->setIdentifiant(sprintf("%s-%s", substr($document->getEtablissement(), strlen("ETABLISSEMENT-")), $document->getDateCreation()->format('Ymd')));

        $id = sprintf("%s-%s", "PLAN", $document->getIdentifiant());

        return $id;
    }
}
