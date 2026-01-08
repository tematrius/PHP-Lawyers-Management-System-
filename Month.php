<?php

class Month{
    public $days = ['Lundi','Mardi','Mercredi','jeudi','Vendredi','Samedi','Dimanche'];
    private $months = [1=>'Janvier','Fevrier','Mars','Avril','Mai','Juin','Juillet','Aout','Septembre','Octobre','Novembre','Decembre'];

    public $month;
    public $year;
    public function __construct(?int $month= null, ?int $year = null)
    {
        if($month === null ){
            $month = intval(date('m'));
        }
        if($year === null){
            $year= intval(date('20y'));
        }
        

        $this->month = $month;
        $this->year = $year ;
    }
    public function getStartingDay(): \DateTime{
        return new \DateTime("{$this->year}-{$this->month}-01");
    }
    public function toString (): string{
        return $this->months[$this->month ]. '  ' .$this->year;


    }
   /* public function getWeeks(): int{
        $start = $this->getStartingDay();
        $end = (clone $start)->modify('+1 month -1 day');
        $weeks = intval($end-> format('W')) -intval($start->format('W')) +1;
        if($weeks < 0){
            $weeks = intval($end-> format('W')) ;
        }
        return $weeks;

    }*/
    public function getWeeks(): int {
        $start = $this->getStartingDay();
        $end = (clone $start)->modify('+1 month -1 day');
        
        // Calcul du nombre de jours dans le mois
        $daysInMonth = $end->diff($start)->days + 1; // On ajoute 1 car la méthode diff exclut le dernier jour
        
        // Calcul du jour de la semaine du premier jour (0 pour lundi, 6 pour dimanche)
        $firstWeekday = intval($start->format('N')) - 1;
        
        // Calcul du nombre total de semaines nécessaires pour afficher le mois
        return ceil(($daysInMonth + $firstWeekday) / 7);
    }
    
    public function withinMonth(\DateTime $date): bool{
        return $this->getStartingDay()->format('y-m') === $date->format('y-m');
    }
    public function nextMonth(): Month{
        $month = $this->month + 1;
        $year = $this->year;
        if($month > 12){
            $month = 1;
            $year += 1;
        }
        return new Month($month, $year);
    }
    public function previewMonth(): Month{
        $month = $this->month - 1;
        $year = $this->year;
        if($month < 1){
            $month = 12;
            $year -= 1;
        }
        return new Month($month, $year);
    }
}