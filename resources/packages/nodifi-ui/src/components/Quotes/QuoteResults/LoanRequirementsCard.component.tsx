import currency from 'currency.js';
import { KeyValue } from '../../common/KeyValue.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';

interface LoanRequirementsCardProps {
  purchasePrice?: string;
  requiredLoanAmount?: string;
  preferredLoanTerm?: string;
}

export function LoanRequirementsCard({
  purchasePrice,
  requiredLoanAmount,
  preferredLoanTerm,
}: LoanRequirementsCardProps) {
  return (
    <LayoutGrid container spacing={2} breakPoints={{ xs: 12, md: 6 }}>
      <KeyValue keyText={'Purchase Price'} valueText={purchasePrice ? currency(purchasePrice).format() : '-'} />
      <KeyValue
        keyText={'Required Loan Amount'}
        valueText={requiredLoanAmount ? currency(requiredLoanAmount).format() : '-'}
      />
      <KeyValue keyText={'Preferred Loan Term'} valueText={preferredLoanTerm ? `${preferredLoanTerm} months` : '-'} />
    </LayoutGrid>
  );
}
