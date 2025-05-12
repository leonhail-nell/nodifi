import Business from '@mui/icons-material/Business';
import Person from '@mui/icons-material/Person';
import { Stack } from '@mui/material';
import { LoanPurposeStepProps } from '../../types';
import { NavigationCard } from '../Cards/NavigationCard.component';

export const LoanPurposeStep = ({ onClickPersonal, onClickBusiness }: LoanPurposeStepProps) => {
  return (
    <Stack display={'flex'} direction={'row'} spacing={3}>
      <NavigationCard title={' Consumer Asset Finance'} icon={Person} sx={{ flexGrow: 1 }} onClick={onClickPersonal}>
        Consumer Asset Finance
      </NavigationCard>
      <NavigationCard title={'Chattel Mortgage / SSA'} icon={Business} sx={{ flexGrow: 1 }} onClick={onClickBusiness}>
        Chattel Mortgage / SSA
      </NavigationCard>
    </Stack>
  );
};
