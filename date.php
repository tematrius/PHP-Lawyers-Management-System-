<?php

class Date{
    var $days = array('Lundi','Mardi','Mercredi','jeudi','Vendredi','Samedi','Dimanche');
    var $months = array('Janvier','Fevrier','Mars','Avril','Mai','Juin','Juillet','Aout','Septembre','Octobre','Novembre','Decembre');

    function getAll($year){
          $r = array();
          /*
          $date = strtotime($year.'-01-01');
          while (date('y',$date) <= $year){
                    $y = date('y',$date);
                    $m = date('n',$date);
                    $d = date('j',$date);
                    
                    $w = str_replace('0','7', date('w',$date));
                    $r[$y] [$m] [$d] = $w;      
                    $date = $date + 24 * 3600;
          }
          */
          $date = new DateTime($year.'-01-01');
          while ($date->format('y') <= $year){
            $y = $date->format('y');
            $m = $date->format('n');
            $d = $date->format('j');
            
            $w = str_replace('0','7', $date->format('w'));
            $r[$y] [$m] [$d] = $w;
            $date->add(new DateInterval('P1D'));
          }          
          return $r;
    }
}