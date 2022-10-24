<?php

namespace App\Nodifi\Enum\Values;

class ApplicationType extends Value
{
    public function toNectar(): ?string
    {
        return [
            'Consumer - Individual' => 'Individual',
            'Consumer - Individual - Non Borrowing Spouse' => 'Individual w NBS',
            'Consumer - Joint' => 'Joint',
            'Commercial - Company' => 'Company',
            'Commercial - Partnership' => 'Partnership',
            'Commercial - PAYG Chattel Mortgage' => 'PAYG Chattel Mortgage',
            'Commercial - Sole Trader' => 'Sole Trader',
            'Commercial - Trust - Individual Trustee' => 'Trust - Individual as Trustee',
            'Commercial - Trust - Company Trustee' => 'Trust - Company as Trustee',
        ][$this->label] ?? $this->value;
    }
}
