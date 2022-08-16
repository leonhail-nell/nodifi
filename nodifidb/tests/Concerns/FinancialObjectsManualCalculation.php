<?php

namespace Tests\Concerns;

trait FinancialObjectsManualCalculation
{
    public function getTotalIncome(): array
    {
        return [
            'consumer-individual' => [
                "Jane Smith" => 12345
            ],
            'consumer-joint' => [
                "Jane Smith" => 12611.5,
                "John Smith" => 66932.5
            ]
        ];
    }
    
    public function getTotalFields(): array
    {
        return [
            'total-expenses' => [
                'general-expense'   => 6860,
                'financial-expense' => 13000,
            ],
            'total-surplus' => 29000,
            'total-assets' => 182098,
            'total-liabilities' => 109000,
            'total-net-position' => 73098,  
        ];
    }
   
}