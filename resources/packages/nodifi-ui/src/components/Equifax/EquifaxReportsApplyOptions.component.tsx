import { Autocomplete, Checkbox, FormControlLabel, Stack, TextField, Typography } from '@mui/material';
import Grid from '@mui/material/Grid2';
import {
  EquifaxEnumsConsentAndReport,
  EquifaxEnumsFormRequestPermissionType,
  EquifaxEnumsInterfaceScoreCard,
} from '@nodifi/types';
import { useCallback, useMemo } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { EquifaxCommercialAccountTypeOptions, EquifaxConsumerAccountTypeOptions } from '../../constants';
import { EquifaxReportsApplyOptionsSchemaType } from '../../schemas';
import { EquifaxAccountTypeCodeOptionsType } from '../../types';
import { LayoutGrid, LayoutGridProps } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

const MAX_SELECTED_SCORECARD = 3;

export type EquifaxReportsApplyOptions = {
  reportsApplyOptions: EquifaxReportsApplyOptionsSchemaType;
};

export interface EquifaxReportsApplyOptionsProps {
  breakPoints?: LayoutGridProps['breakPoints'];
}

export const EquifaxReportsApplyOptions = ({
  breakPoints = { xs: 12, sm: 6, md: 3 },
}: EquifaxReportsApplyOptionsProps) => {
  const {
    formState: { errors },
    control,
    watch,
  } = useFormContext<{
    reportsApplyOptions: EquifaxReportsApplyOptionsSchemaType;
  }>();

  const scorecardId = watch('reportsApplyOptions.scorecardId');
  const consentAndReport = watch('reportsApplyOptions.consentAndReport');
  const permissionType = watch('reportsApplyOptions.permissionType');

  const accountTypeCodeOptions: EquifaxAccountTypeCodeOptionsType[] = useMemo(
    () =>
      permissionType === EquifaxEnumsFormRequestPermissionType.Consumer
        ? EquifaxConsumerAccountTypeOptions
        : EquifaxCommercialAccountTypeOptions,
    [permissionType]
  );

  const consentAndReportOptions: string[] = useMemo(
    () =>
      permissionType === EquifaxEnumsFormRequestPermissionType.Consumer
        ? [EquifaxEnumsConsentAndReport.Default, EquifaxEnumsConsentAndReport.ConsumerCommercial]
        : [EquifaxEnumsConsentAndReport.Default],
    [permissionType]
  );

  const checkScorecard = useCallback(
    (name: string): boolean => {
      if (scorecardId.length < MAX_SELECTED_SCORECARD) {
        return false;
      }
      return !scorecardId.includes(name);
    },
    [scorecardId]
  );

  return (
    <Stack>
      <LayoutGrid spacing={2} breakPoints={breakPoints}>
        <FieldWrapper
          fieldId="accountTypeCode"
          label="Account Type"
          error={!!errors.reportsApplyOptions?.accountTypeCode}
          errorMessage={errors.reportsApplyOptions?.accountTypeCode?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name="reportsApplyOptions.accountTypeCode"
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  onChange={(_, data) => {
                    onChange(data?.value);
                  }}
                  value={accountTypeCodeOptions.find((o) => o.value === value) ?? null}
                  isOptionEqualToValue={(option, value) => option.value === value.value}
                  options={accountTypeCodeOptions}
                  renderInput={(params) => (
                    <TextField {...params} error={error} {...field} placeholder="Select" inputRef={ref} />
                  )}
                />
              )}
            />
          )}
        />

        <FieldWrapper
          fieldId="enquiryAmount"
          label="Amount Required"
          error={!!errors.reportsApplyOptions?.enquiryAmount}
          errorMessage={errors.reportsApplyOptions?.enquiryAmount?.message}
          renderField={(error) => (
            <CurrencyField name="reportsApplyOptions.enquiryAmount" control={control} error={error} placeholder="0" />
          )}
        />

        {permissionType === EquifaxEnumsFormRequestPermissionType.Consumer && (
          <LayoutGridItem breakPoints={{ xs: 12 }}>
            <FieldWrapper
              fieldId={'scorecardId'}
              label={"Scorecard ID's"}
              fullWidth
              error={!!errors.reportsApplyOptions?.scorecardId}
              errorMessage={errors.reportsApplyOptions?.scorecardId?.message}
              renderField={() => (
                <>
                  <Grid container spacing={2}>
                    {Object.values(EquifaxEnumsInterfaceScoreCard).map((scorecard) => (
                      <Grid {...breakPoints} key={scorecard}>
                        <Controller
                          name={`reportsApplyOptions.scorecardId`}
                          control={control}
                          render={({ field: { onChange, ...field } }) => (
                            <FormControlLabel
                              label={scorecard}
                              disabled={checkScorecard(scorecard)}
                              control={
                                <Checkbox
                                  {...field}
                                  checked={scorecardId?.includes(scorecard)}
                                  value={scorecard}
                                  onChange={(e, d) =>
                                    onChange(
                                      d
                                        ? [...scorecardId, e.currentTarget.value]
                                        : scorecardId.filter((s) => s !== e.currentTarget.value)
                                    )
                                  }
                                />
                              }
                            />
                          )}
                        />
                      </Grid>
                    ))}
                  </Grid>
                  <Typography variant="small">A maximum of 3 scorecards can be selected to run per report.</Typography>
                </>
              )}
            />
          </LayoutGridItem>
        )}

        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <FieldWrapper
            fieldId={'consentAndReport'}
            label={'Consent and Report Options'}
            fullWidth
            error={!!errors.reportsApplyOptions?.consentAndReport}
            errorMessage={errors.reportsApplyOptions?.consentAndReport?.message}
            renderField={() => (
              <>
                {consentAndReportOptions.map((option) => (
                  <Controller
                    name={`reportsApplyOptions.consentAndReport`}
                    control={control}
                    key={option}
                    render={({ field: { onChange, ...field } }) => (
                      <FormControlLabel
                        label={option}
                        control={
                          <Checkbox
                            {...field}
                            checked={consentAndReport?.includes(option)}
                            value={option}
                            onChange={(e, d) =>
                              onChange(
                                d
                                  ? [...consentAndReport, e.currentTarget.value]
                                  : consentAndReport.filter((s) => s !== e.currentTarget.value)
                              )
                            }
                          />
                        }
                      />
                    )}
                  />
                ))}
              </>
            )}
          />
        </LayoutGridItem>
      </LayoutGrid>
    </Stack>
  );
};
