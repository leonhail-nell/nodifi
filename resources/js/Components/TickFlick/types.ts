import type { FunctionalComponent } from 'vue';

export type LoanType = {
  text: 'Consumer Asset' | 'Personal Loan' | 'Commercial Asset' | 'Business Funding';
  loanType: 'Asset Finance' | 'Unsecured';
  applicationType: 'Consumer - Individual' | 'Commercial - Sole Trader';
  icon: FunctionalComponent;
};
