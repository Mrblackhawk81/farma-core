<?php
App::uses('CakeTime', 'Utility');
class SalesreportsController extends AdminAppController
{
    public $components = array('HighCharts.HighCharts');
    public function index()
    {
        $cond=array();$cond1=array();$date="";$dateBetween=false;
        $userId=$this->adminValue['User']['id'];
         if($userId!=1){
        $cond=array('Salesreport.user_id'=>$userId);
        }
        if ($this->request->is('post'))
        {
            if($this->request->data['Salesreport']['date'])
            {
                $date=$this->request->data['Salesreport']['date']['year'];
            }
            if($this->request->data['Salesreport']['start_date'] && $this->request->data['Salesreport']['end_date'])
            {
                $cond[]=array('Salesreport.created BETWEEN ? AND ? '=>array(CakeTime::format('Y-m-d',$this->request->data['Salesreport']['start_date']),CakeTime::format('Y-m-d',$this->request->data['Salesreport']['end_date'])));
                $dateBetween=true;
            }
                        
        }
        $graphMonth=array();
        $months=array();
        $performanceChartData=array();
        if($dateBetween==false){
        for ($i = 0; $i < 12; ++$i)
        {
            if(strlen($date)>0)
            {
                $year=$date;
                $searchDate=$year.'-'.(12-$i).'-01';
                $month=CakeTime::format('m',$searchDate);                
                $monthName=CakeTime::format('M Y',$searchDate);
            }
            else
            {
                $year=CakeTime::format("-$i months",'%Y',$this->siteTimezone);
                $month=CakeTime::format("-$i months",'%m',$this->siteTimezone);
                $monthName=CakeTime::format("-$i months",'%B %Y',$this->siteTimezone);
            }
            
            $salesCount=$this->Salesreport->find('count',array('conditions'=>array('Salesreport.finaltotal IS NOT NULL','MONTH(Salesreport.created)'=>$month,'YEAR(Salesreport.created)'=>$year,$cond)));
            $earningArr=$this->Salesreport->find('all',array('fields'=>array('SUM(Salesreport.finaltotal) AS earning'),
                                                             'conditions'=>array('MONTH(Salesreport.created)'=>$month,'YEAR(Salesreport.created)'=>$year,$cond)));
            
                       
            
            if($earningArr[0][0]['earning']==null)
            $earning=0;
            else
            $earning=$earningArr[0][0]['earning'];
            
            $graphMonth[]=$monthName;
            $months[]['MonthArr'] = array('monthName'=>$monthName,'salesCount'=>$salesCount,'earning'=>$earning);
            $performanceChartData[]=(float) $earning;
            
            
        }
        }
        $graphMonth=array_reverse($graphMonth);
        $months=array_reverse($months);
        $currMonth=CakeTime::format('m',$this->siteTimezone);
        $currYear=CakeTime::format('Y',$this->siteTimezone);
        $totalSalesCount=$this->Salesreport->find('count',array('conditions'=>array('Salesreport.finaltotal IS NOT NULL',$cond)));
        
        $earningArr=$this->Salesreport->find('all',array('fields'=>array('SUM(Salesreport.finaltotal) AS earning'),
                                                         'conditions'=>array('Salesreport.finaltotal IS NOT NULL',$cond)));
        $earningArr1=$this->Salesreport->find('all',array('fields'=>array('SUM(Salesreport.finaltotal) AS earning'),
                                                           'conditions'=>array('Salesreport.finaltotal IS NOT NULL','MONTH(Salesreport.created)'=>$currMonth,'YEAR(Salesreport.created)'=>$currYear,$cond)));
        $monthSalesCount=$this->Salesreport->find('count',array('conditions'=>array('Salesreport.finaltotal IS NOT NULL','Salesreport.finaltotal IS NOT NULL','MONTH(Salesreport.created)'=>$currMonth,'YEAR(Salesreport.created)'=>$currYear,$cond)));
        
        
        
        
        
        if($earningArr[0][0]['earning']==null)
        $totalEearning=0;
        else
        $totalEearning=$earningArr[0][0]['earning'];
        if($earningArr1[0][0]['earning']==null)
        $earningMonth=0;
        else
        $earningMonth=$earningArr1[0][0]['earning'];
        $tooltipFormatFunction ="function() { return '<b>'+ this.series.name +'</b><br/>'+ this.x +': '+''+ this.y ;}";
        $chartName = "My Chartdl";
        $mychart = $this->HighCharts->create($chartName,'line');
        $this->HighCharts->setChartParams(
                                          $chartName,
                                          array(
                                                'renderTo'=> "mywrapperdl",  // div to display chart inside
                                                'title'=>__('Sales Earning'),
                                                'titleAlign'=> 'center',
                                                'creditsEnabled'=> FALSE,
                                                'xAxisLabelsEnabled'=> TRUE,
                                                'xAxisCategories'=> $graphMonth,
                                                'yAxisTitleText'=> '',
                                                'tooltipEnabled'=> TRUE,
                                                'tooltipFormatter'=> $tooltipFormatFunction,
                                                'enableAutoStep'=> FALSE,
                                                'plotOptionsShowInLegend'=> TRUE,                                              
                                                )
                                          );
        $series = $this->HighCharts->addChartSeries();
        $series->addName(__('Sales Report'))->addData(array_reverse($performanceChartData));
        $mychart->addSeries($series);
        $this->set('totalSalesCount',$totalSalesCount);
        $this->set('totalEearning',$totalEearning);
        $this->set('earningMonth',$earningMonth);
        $this->set('monthSalesCount',$monthSalesCount);
        $this->set('salesReport',$months);
        $this->set('dateBetween',$dateBetween);
    }
    
}