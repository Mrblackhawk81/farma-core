<?php
App::uses('CakeTime', 'Utility');
class SalereturnreportsController extends AdminAppController
{
    public $components = array('HighCharts.HighCharts');
    public function index()
    {
        $cond=array();$cond1=array();$date="";$dateBetween=false;
        $userId=$this->adminValue['User']['id'];
        if($userId!=1){
        $cond=array('Salereturnreport.user_id'=>$userId);
        }
        if ($this->request->is('post'))
        {
            if($this->request->data['Salereturnreport']['date'])
            {
                $date=$this->request->data['Salereturnreport']['date']['year'];
            }
            if($this->request->data['Salereturnreport']['start_date'] && $this->request->data['Salereturnreport']['end_date'])
            {
                $cond[]=array('Salereturnreport.created BETWEEN ? AND ?'=>array(CakeTime::format('Y-m-d',$this->request->data['Salereturnreport']['start_date']),CakeTime::format('Y-m-d',$this->request->data['Salereturnreport']['end_date'])));
                $dateBetween=true;
            }
        }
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
            $salesCount=$this->Salereturnreport->find('count',array('conditions'=>array('MONTH(Salereturnreport.created)'=>$month,'YEAR(Salereturnreport.created)'=>$year,$cond)));
            $earningArr=$this->Salereturnreport->find('all',array('fields'=>array('SUM(Salereturnreport.total) AS earning'),
                                                             'conditions'=>array('MONTH(Salereturnreport.created)'=>$month,'YEAR(Salereturnreport.created)'=>$year,$cond)));
            
            
            if($earningArr[0][0]['earning']==null)
            $earning=0;
            else
            $earning=$earningArr[0][0]['earning'];
            $graphMonth[]=$monthName;
            $months[]['MonthArr'] = array('monthName'=>$monthName,'salesCount'=>$salesCount,'earning'=>$earning);
            $performanceChartData[]=(float) $earning;
        }
        $graphMonth=array_reverse($graphMonth);
        $months=array_reverse($months);
        $currMonth=CakeTime::format('m',$this->siteTimezone);
        $currYear=CakeTime::format('Y',$this->siteTimezone);
        
        $totalSalesCount=$this->Salereturnreport->find('count',array('conditions'=>$cond));
        $earningArr=$this->Salereturnreport->find('all',array('fields'=>array('SUM(Salereturnreport.total) AS earning'),
                                                         'conditions'=>$cond));
        $earningArr1=$this->Salereturnreport->find('all',array('fields'=>array('SUM(Salereturnreport.total) AS earning'),
                                                           'conditions'=>array('MONTH(Salereturnreport.created)'=>$currMonth,'YEAR(Salereturnreport.created)'=>$currYear,$cond)));
        $monthSalesCount=$this->Salereturnreport->find('count',array('conditions'=>array('MONTH(Salereturnreport.created)'=>$currMonth,'YEAR(Salereturnreport.created)'=>$currYear,$cond)));
        
        
        
        
        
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
                                                'title'=>__('Sale Return Report'),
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
        $series->addName(__('Sale Return Report'))->addData(array_reverse($performanceChartData));
        $mychart->addSeries($series);
        $this->set('totalSalesCount',$totalSalesCount);
        $this->set('totalEearning',$totalEearning);
        $this->set('earningMonth',$earningMonth);
        $this->set('monthSalesCount',$monthSalesCount);
        $this->set('salesReport',$months);
        
        $this->set('dateBetween',$dateBetween);
    }
    
}