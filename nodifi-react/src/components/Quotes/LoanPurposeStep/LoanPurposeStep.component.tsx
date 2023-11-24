import { NavigationCard } from '@/components';
import { LoanPurposeStepProps } from '@/pages';
import { Business, Person } from '@mui/icons-material';
import { Stack } from '@mui/material';

export const LoanPurposeStep = ({ onClickPersonal, onClickBusiness }: LoanPurposeStepProps) => {
  return (
    <Stack display={'flex'} direction={'row'} spacing={3}>
      <NavigationCard title={'Personal'} icon={Person} sx={{ flexGrow: 1 }} onClick={onClickPersonal}>
        Personal
      </NavigationCard>
      <NavigationCard title={'Business'} icon={Business} sx={{ flexGrow: 1 }} onClick={onClickBusiness}>
        Personal
      </NavigationCard>
    </Stack>
  );
};
