import { Alert, Box, Stack } from '@mui/material';
import { NodifiEnumValuesIncomeSituation } from '@nodifi/types';
import { useMemo, useState } from 'react';
import { Control, useWatch } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { useApplicants } from '../../../hooks';
import { usePlatformContext } from '../../../providers';
import { EditIncomeFormSchemaType } from '../../../schemas';
import { ContentSection } from '../../Applications/ContentSection.component';
import { IncomeFormMapper } from '../../Blocks/Income/IncomeFormMapper.component';
import { IncomeSummaryTable } from '../../Blocks/Income/IncomeSummaryTable.component';

interface EditIncomeContentProps {
  control: Control<EditIncomeFormSchemaType>;
  applicantIncomes?: App.ApplicationForms.Incomes.Data.Responses.IncomeOverviewData;
  showDuplicatePrimaryWarning?: boolean;
}

export const EditIncomeContent = ({
  control,
  applicantIncomes,
  showDuplicatePrimaryWarning = false,
}: EditIncomeContentProps) => {
  const { application } = useParams();
  const { data: applicants } = useApplicants(application, { useErrorBoundary: true });
  const [expanded, setExpanded] = useState(true);
  const { isCustomerPortal } = usePlatformContext();

  const kind = useWatch({ control, name: 'kind' });
  const situation = useWatch({ control, name: 'situation' });
  const isPreviousIncome = useMemo(() => situation === NodifiEnumValuesIncomeSituation.Previous, [situation]);

  return (
    <>
      {!isCustomerPortal && (
        <Box marginBottom={2}>
          <ContentSection heading="Income Summary" expanded={expanded} onExpanded={() => setExpanded(!expanded)}>
            <IncomeSummaryTable
              incomes={[...(applicantIncomes?.currentIncomes ?? []), ...(applicantIncomes?.previousIncomes ?? [])]}
            />
          </ContentSection>
        </Box>
      )}

      <Stack spacing={2}>
        {showDuplicatePrimaryWarning && (
          <Alert severity={'warning'} sx={{ width: '100%' }}>
            This will remove any existing primary income already set.
          </Alert>
        )}
        <IncomeFormMapper kind={kind} applicants={applicants} isPreviousIncome={isPreviousIncome} />
      </Stack>
    </>
  );
};
