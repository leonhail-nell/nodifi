import { Alert, Box } from '@mui/material';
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
import { IncomeTypeSelector } from '../../Blocks/Income/IncomeTypeSelector.component';

interface AddIncomeContentProps {
  control: Control<EditIncomeFormSchemaType>;
  shouldDefaultToSecondary?: boolean;
  applicantIncomes?: App.ApplicationForms.Incomes.Data.Responses.IncomeOverviewData;
  onSelect: (kind: string) => void;
}

export const AddIncomeContent = ({
  control,
  shouldDefaultToSecondary = false,
  applicantIncomes,
  onSelect,
}: AddIncomeContentProps) => {
  const { application } = useParams();
  const [expanded, setExpanded] = useState(true);
  const { data: applicants } = useApplicants(application, { useErrorBoundary: true });
  const { isCustomerPortal } = usePlatformContext();

  const kind = useWatch({ control, name: 'kind' });
  const situation = useWatch({ control, name: 'situation' });
  const isPreviousIncome = useMemo(() => situation === NodifiEnumValuesIncomeSituation.Previous, [situation]);

  return (
    <>
      {!kind ? (
        <IncomeTypeSelector onSelected={(item) => onSelect(item.value.kind)} />
      ) : (
        <>
          {!isCustomerPortal && (
            <Box marginBottom={2}>
              <ContentSection heading={'Income Summary'} expanded={expanded} onExpanded={() => setExpanded(!expanded)}>
                <IncomeSummaryTable
                  incomes={[...(applicantIncomes?.currentIncomes ?? []), ...(applicantIncomes?.previousIncomes ?? [])]}
                />
              </ContentSection>
            </Box>
          )}
          {shouldDefaultToSecondary && situation === NodifiEnumValuesIncomeSituation.Current && (
            <Alert severity={'warning'} sx={{ width: '100%' }}>
              This will remove any existing primary income already set.
            </Alert>
          )}
          <IncomeFormMapper kind={kind} applicants={applicants} isPreviousIncome={isPreviousIncome} />
        </>
      )}
    </>
  );
};
