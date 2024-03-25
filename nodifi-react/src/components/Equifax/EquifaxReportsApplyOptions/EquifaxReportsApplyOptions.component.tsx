import {
  CurrencyField,
  EquifaxReportsApplyOptionsSchemaType,
  FieldWrapper,
  LayoutGrid,
  LayoutGridItem,
  LayoutGridProps,
} from '@/components';
import { equifaxConsumerAccountTypeOptions } from '@/constants';
import { consentAndReportOptionsOptions } from '@/types';
import { EquifaxEnumsInterfaceScoreCard } from '@/types/enums';
import { Autocomplete, Checkbox, FormControlLabel, Stack, TextField, Typography } from '@mui/material';
import Grid from '@mui/material/Unstable_Grid2';
import { useCallback } from 'react';
import { Controller, useFormContext } from 'react-hook-form';

const MAX_SELECTED_SCORECARD = 3;

export type EquifaxReportsApplyOptions = {
  reportsApplyOptions: EquifaxReportsApplyOptionsSchemaType;
};

export interface EquifaxReportsApplyOptionsProps {
  breakPoints?: LayoutGridProps;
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

  const scorecardIds = watch('reportsApplyOptions.scorecardIds');
  const consentAndReportOptions = watch('reportsApplyOptions.consentAndReportOptions');

  const checkScorecard = useCallback(
    (name: string): boolean => {
      if (scorecardIds.length < MAX_SELECTED_SCORECARD) {
        return false;
      }
      return !scorecardIds.includes(name);
    },
    [scorecardIds]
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
                  value={equifaxConsumerAccountTypeOptions.find((o) => o.value === value) ?? null}
                  isOptionEqualToValue={(option, value) => option.value === value.value}
                  options={equifaxConsumerAccountTypeOptions}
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
            <CurrencyField
              name="reportsApplyOptions.enquiryAmount"
              thousandSeparator={''}
              control={control}
              error={error}
            />
          )}
        />

        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <FieldWrapper
            fieldId={'scorecardIds'}
            label={"Scorecard ID's"}
            fullWidth
            error={!!errors.reportsApplyOptions?.scorecardIds}
            errorMessage={errors.reportsApplyOptions?.scorecardIds?.message}
            renderField={() => (
              <>
                <Grid container spacing={2}>
                  {Object.values(EquifaxEnumsInterfaceScoreCard).map((scorecard) => (
                    <Grid {...breakPoints}>
                      <Controller
                        name={`reportsApplyOptions.scorecardIds`}
                        control={control}
                        key={scorecard}
                        render={({ field: { onChange, ...field } }) => (
                          <FormControlLabel
                            label={scorecard}
                            disabled={checkScorecard(scorecard)}
                            control={
                              <Checkbox
                                {...field}
                                checked={scorecardIds?.includes(scorecard)}
                                value={scorecard}
                                onChange={(e, d) =>
                                  onChange(
                                    d
                                      ? [...scorecardIds, e.currentTarget.value]
                                      : scorecardIds.filter((s) => s !== e.currentTarget.value)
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

        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <FieldWrapper
            fieldId={'consentAndReportOptions'}
            label={'Consent and Report Options'}
            fullWidth
            error={!!errors.reportsApplyOptions?.consentAndReportOptions}
            errorMessage={errors.reportsApplyOptions?.consentAndReportOptions?.message}
            renderField={() => (
              <>
                {consentAndReportOptionsOptions.map((option) => (
                  <Controller
                    name={`reportsApplyOptions.consentAndReportOptions`}
                    control={control}
                    key={option}
                    render={({ field: { onChange, ...field } }) => (
                      <FormControlLabel
                        label={option}
                        control={
                          <Checkbox
                            {...field}
                            checked={consentAndReportOptions?.includes(option)}
                            value={option}
                            onChange={(e, d) =>
                              onChange(
                                d
                                  ? [...consentAndReportOptions, e.currentTarget.value]
                                  : consentAndReportOptions.filter((s) => s !== e.currentTarget.value)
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
