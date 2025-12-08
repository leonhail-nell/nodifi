import HelpOutlineOutlinedIcon from '@mui/icons-material/HelpOutlineOutlined';
import { Button, Stack, Typography } from '@mui/material';
import { useMemo } from 'react';
import { Modal } from '../../../../constants';
import { useModal } from '../../../../hooks';
import { FormulaDrawer } from '../../../common/FormulaDrawer.component';
import { DebtServicingExerciseTable } from './DebtServicingExerciseTable.component';
import { ServiceRatiosTable } from './ServiceRatiosTable.component';

interface ReadOnlyDebtServicingRatiosProps {
  debtRatios?: App.ApplicationForms.CommercialScenarios.Data.Responses.DebtServicingRatios.DebtServicingRatioOutput;
  scorecards?: App.Calculators.FinancialScorecards.Data.Responses.ScorecardData[];
}

export const ReadOnlyDebtServicingRatios = ({ debtRatios, scorecards }: ReadOnlyDebtServicingRatiosProps) => {
  const [openFormulas] = useModal(Modal.FormulaDrawer);

  const businessName = useMemo(() => scorecards?.map((scorecard) => scorecard.entityName), [scorecards]);

  return (
    <Stack spacing={3}>
      <Stack spacing={2}>
        <Stack direction="row" justifyContent={'space-between'}>
          <Typography variant="h2">Debt Servicing Ratios</Typography>
          <Button variant="text" onClick={openFormulas} startIcon={<HelpOutlineOutlinedIcon />}>
            View Formulas
          </Button>
        </Stack>
        {businessName?.length && (
          <Stack direction={'row'} spacing={1}>
            <Typography variant={'body2'}>For:</Typography>
            <Typography>{businessName.join(', ')}</Typography>
          </Stack>
        )}
      </Stack>

      <ServiceRatiosTable label={'Existing'} serviceRatio={debtRatios?.existingServicingRatios} />

      <DebtServicingExerciseTable
        availableServicing={debtRatios?.availableServicing}
        commitments={debtRatios?.commitments}
        surplusOrDeficit={debtRatios?.surplusOrDeficit}
      />

      <ServiceRatiosTable label={'Proposed'} serviceRatio={debtRatios?.proposedServicingRatios} />

      <FormulaDrawer />
    </Stack>
  );
};
