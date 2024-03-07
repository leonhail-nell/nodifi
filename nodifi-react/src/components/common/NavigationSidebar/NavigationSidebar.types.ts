import { LoanTypeWithCommercial } from '@/constants';
import { SvgIconComponent } from '@mui/icons-material';

export type KeyOfLoanTypeWithCommercial = keyof typeof LoanTypeWithCommercial;
export type TypeOfLoanTypeWithCommercial = (typeof LoanTypeWithCommercial)[KeyOfLoanTypeWithCommercial];

export type ListItemType = {
  route: string;
  title: string;
  icon?: SvgIconComponent;
};
