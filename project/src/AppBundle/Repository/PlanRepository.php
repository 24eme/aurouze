<?php

namespace AppBundle\Repository;

use Doctrine\ODM\MongoDB\DocumentRepository;
use MongoDate as MongoDate;
use AppBundle\Manager\ContratManager;
use AppBundle\Repository\SocieteRepository;
use AppBundle\Repository\BaseRepository;

class PlanRepository extends BaseRepository {

    public function findByEtablissement($etablissementId) {
        return $this->createQueryBuilder()
                    ->field('etablissement')->equals($etablissementId->getId())
                    ->getQuery()->execute();
    }

    public function findLast($etablissementId)
    {
        $plan = $this->createQueryBuilder()
            ->field('etablissement')->equals($etablissementId)
            ->sort(['dateCreation' => 'DESC'])
            ->getQuery();

        return $plan->getSingleResult();
    }

    public function findByQuery($q)
    {
        $q = str_replace(",", "", $q);
        $q = "\"".str_replace(" ", "\" \"", $q)."\"";
    	$resultSet = array();
    	$itemResultSet = $this->command([
        'find' => 'Plan',
        'filter' => ['$text' => ['$search' => $q]],
        'projection' => ['score' => [ '$meta' => "textScore" ]],
        'sort' => ['score' => [ '$meta' => "textScore" ]],
        'limit' => 100

    ]);

    		foreach ($itemResultSet as $itemResult) {
    			$resultSet[] = array("doc" => $this->uow->getOrCreateDocument('\AppBundle\Document\Plan', $itemResult), "score" => $itemResult['score']);
    		}
    	return $resultSet;
    }


}
