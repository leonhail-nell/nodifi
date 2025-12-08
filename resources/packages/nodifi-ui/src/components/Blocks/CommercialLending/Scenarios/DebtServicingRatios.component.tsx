import HelpOutlineOutlinedIcon from '@mui/icons-material/HelpOutlineOutlined';
import { Autocomplete, Button, Stack, TextField, ToggleButton, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { EnumsCommercialLendingDebtServicingMethod } from '@nodifi/types';
import { Controller, useFormContext } from 'react-hook-form';
import { Modal } from '../../../../constants';
import { useModal } from '../../../../hooks';
import { EditScenarioSchemaType } from '../../../../schemas';
import { FormulaDrawer } from '../../../common/FormulaDrawer.component';
import { FieldWrapper } from '../../../Forms/FieldWrapper/FieldWrapper.component';
import { ToggleButtonField } from '../../../Forms/ToggleButtonField.component';
import { DebtServicingExerciseTable } from './DebtServicingExerciseTable.component';
import { ServiceRatiosTable } from './ServiceRatiosTable.component';

interface DebtServicingRatiosProps {
  debtRatios?: App.ApplicationForms.CommercialScenarios.Data.Responses.DebtServicingRatios.DebtServicingRatioOutput;
  scorecards?: App.Calculators.FinancialScorecards.Data.Responses.ScorecardData[];
  hasConsolidatedGroup?: boolean;
  hasSummarisedFinancials?: boolean;
}

export const DebtServicingRatios = ({
  debtRatios,
  scorecards = [],
  hasConsolidatedGroup = false,
  hasSummarisedFinancials = false,
}: DebtServicingRatiosProps) => {
  const { control, watch } = useFormContext<EditScenarioSchemaType>();
  const [openFormulas] = useModal(Modal.FormulaDrawer);
  const debtServicingMethod = watch('debtServicingMethod');
  const selectedScorecards = watch('debtServicingScorecards');

  return (
    <Stack spacing={3}>
      <Stack spacing={1}>
        <Stack direction="row" justifyContent={'space-between'}>
          <Typography variant="h2">Debt Servicing Ratios</Typography>
          <Button variant="text" onClick={openFormulas} startIcon={<HelpOutlineOutlinedIcon />}>
            View Formulas
          </Button>
        </Stack>

        {hasSummarisedFinancials && (
          <FieldWrapper
            sx={{ maxWidth: 350 }}
            label={'Debt Servicing Method'}
            fieldId={'debtServicingMethod'}
            renderField={() => (
              <ToggleButtonField id={'debtServicingMethod'} name={'debtServicingMethod'} control={control} exclusive>
                {Object.values(EnumsCommercialLendingDebtServicingMethod).map((value) => (
                  <ToggleButton key={value} value={value}>
                    {t(value, { ns: 'commercialDebtServicingMethod' })}
                  </ToggleButton>
                ))}
              </ToggleButtonField>
            )}
          />
        )}

        {(debtServicingMethod === EnumsCommercialLendingDebtServicingMethod.SelectBusinesses ||
          !hasConsolidatedGroup) && (
          <FieldWrapper
            fieldId={'debtServicingScorecards'}
            label={'Select Servicing Scorecard'}
            helpText={'Servicing ratios will be calculated based on the scorecard selected.'}
            renderField={(error) => (
              <Controller
                control={control}
                name={'debtServicingScorecards'}
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id={'debtServicingScorecards'}
                    ChipProps={{ size: 'small' }}
                    onChange={(_, data) => {
                      onChange(data?.map((item) => item.scorecardId) ?? []);
                    }}
                    value={scorecards.filter((scorecard) => value.includes(scorecard.scorecardId))}
                    getOptionKey={(option) => option.scorecardId}
                    getOptionLabel={(option) => option.entityName}
                    isOptionEqualToValue={(option, value) => option.scorecardId === value.scorecardId}
                    options={scorecards ?? []}
                    renderInput={(params) => (
                      <TextField
                        {...params}
                        error={error}
                        {...field}
                        inputRef={ref}
                        placeholder={selectedScorecards.length > 0 ? '' : 'All Scorecards'}
                      />
                    )}
                    multiple
                    selectOnFocus
                    clearOnBlur
                    limitTags={3}
                  />
                )}
              />
            )}
          />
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
