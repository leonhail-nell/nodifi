import {
  CurrencyField,
  EquifaxReportsScoreSeekerOptionsSchemaType,
  FieldWrapper,
  LayoutGrid,
  LayoutGridItem,
  LayoutGridProps,
} from '@/components';
import { equifaxConsumerAccountTypeOptions } from '@/constants';
import {
  EquifaxEnumsFormRequestPermissionType,
  EquifaxEnumsFormRequestScoreSeekerReportType,
  EquifaxEnumsInterfaceScoreCard,
  TypeOfEquifaxEnumsFormRequestScoreSeekerReportType,
} from '@/types/enums';
import {
  Autocomplete,
  Checkbox,
  FormControlLabel,
  Radio,
  RadioGroup,
  Stack,
  TextField,
  ToggleButton,
  ToggleButtonGroup,
  Typography,
} from '@mui/material';
import Grid from '@mui/material/Unstable_Grid2';
import { useCallback } from 'react';
import { Controller, useFormContext } from 'react-hook-form';

const MAX_SELECTED_SCORECARD = 3;

export type EquifaxReportsScoreSeekerOptions = {
  scoreSeekerOptions: EquifaxReportsScoreSeekerOptionsSchemaType;
};

export interface EquifaxReportsScoreSeekerOptionsProps {
  breakPoints?: LayoutGridProps;
}

export const EquifaxReportsScoreSeekerOptions = ({
  breakPoints = { xs: 12, sm: 6, md: 3 },
}: EquifaxReportsScoreSeekerOptionsProps) => {
  const {
    formState: { errors },
    setValue,
    control,
    watch,
  } = useFormContext<{
    scoreSeekerOptions: EquifaxReportsScoreSeekerOptionsSchemaType;
  }>();

  const reportType = watch('scoreSeekerOptions.reportType');
  const scorecardId = watch('scoreSeekerOptions.scorecardId');
  const enquiryAmount = watch('scoreSeekerOptions.enquiryAmount');
  const accountTypeCode = watch('scoreSeekerOptions.accountTypeCode');
  const permissionType = watch('scoreSeekerOptions.permissionType');

  const isBehavioural = useCallback(
    (type: TypeOfEquifaxEnumsFormRequestScoreSeekerReportType) =>
      EquifaxEnumsFormRequestScoreSeekerReportType.Behavioural === type,
    []
  );

  const handleReportTypeChange = useCallback(
    (type: TypeOfEquifaxEnumsFormRequestScoreSeekerReportType) => {
      setValue('scoreSeekerOptions', {
        reportType: type,
        enquiryAmount: isBehavioural(type) ? '' : enquiryAmount,
        accountTypeCode: accountTypeCode,
        permissionType: isBehavioural(type) ? EquifaxEnumsFormRequestPermissionType.ConsumerCommercial : permissionType,
        scorecardId: isBehavioural(type)
          ? [EquifaxEnumsInterfaceScoreCard.OneScore, EquifaxEnumsInterfaceScoreCard.Comprehensive]
          : [
              EquifaxEnumsInterfaceScoreCard.OneScore,
              EquifaxEnumsInterfaceScoreCard.Comprehensive,
              EquifaxEnumsInterfaceScoreCard.Negative,
            ],
      });
    },
    [setValue, isBehavioural, enquiryAmount, accountTypeCode, permissionType]
  );

  const checkScorecard = useCallback(
    (name: string): boolean => {
      if (isBehavioural(reportType)) {
        return true;
      }
      if (scorecardId.length < MAX_SELECTED_SCORECARD) {
        return false;
      }
      return !scorecardId.includes(name);
    },
    [reportType, scorecardId, isBehavioural]
  );

  return (
    <Stack>
      <LayoutGrid spacing={2} breakPoints={breakPoints}>
        <FieldWrapper
          fieldId="reportType"
          label="Report Type"
          error={!!errors.scoreSeekerOptions?.reportType}
          errorMessage={errors.scoreSeekerOptions?.reportType?.message}
          renderField={() => (
            <Controller
              control={control}
              name="scoreSeekerOptions.reportType"
              render={({ field: { onChange, value, ...field } }) => (
                <ToggleButtonGroup
                  {...field}
                  value={value}
                  onChange={(_, type) => {
                    onChange(type);
                    handleReportTypeChange(type);
                  }}
                  exclusive
                  fullWidth
                >
                  {Object.values(EquifaxEnumsFormRequestScoreSeekerReportType).map((option) => (
                    <ToggleButton sx={{ flexGrow: 1 }} value={option} key={option}>
                      {option}
                    </ToggleButton>
                  ))}
                </ToggleButtonGroup>
              )}
            />
          )}
        />

        <LayoutGridItem sx={{ display: { xs: 'none', sm: 'block', md: breakPoints?.md ? 'none' : 'block' } }} />

        {reportType === EquifaxEnumsFormRequestScoreSeekerReportType.WhatIf && (
          <FieldWrapper
            fieldId="accountTypeCode"
            label="Account Type"
            error={!!errors.scoreSeekerOptions?.accountTypeCode}
            errorMessage={errors.scoreSeekerOptions?.accountTypeCode?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name="scoreSeekerOptions.accountTypeCode"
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
        )}

        {reportType === EquifaxEnumsFormRequestScoreSeekerReportType.WhatIf && (
          <FieldWrapper
            fieldId="enquiryAmount"
            label="Amount Required"
            error={!!errors.scoreSeekerOptions?.enquiryAmount}
            errorMessage={errors.scoreSeekerOptions?.enquiryAmount?.message}
            renderField={(error) => (
              <CurrencyField
                name="scoreSeekerOptions.enquiryAmount"
                thousandSeparator={''}
                control={control}
                error={error}
                decimalScale={2}
              />
            )}
          />
        )}

        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <FieldWrapper
            fieldId={'permissionType'}
            label={'Permission Type'}
            fullWidth
            disableHelperText
            error={!!errors.scoreSeekerOptions?.permissionType}
            errorMessage={errors.scoreSeekerOptions?.permissionType?.message}
            renderField={() => (
              <Controller
                name={`scoreSeekerOptions.permissionType`}
                control={control}
                render={({ field }) => (
                  <RadioGroup {...field}>
                    <LayoutGrid spacing={2} breakPoints={breakPoints}>
                      {Object.values(EquifaxEnumsFormRequestPermissionType).map((type) => (
                        <FormControlLabel
                          value={type}
                          disabled={reportType === EquifaxEnumsFormRequestScoreSeekerReportType.Behavioural}
                          control={<Radio />}
                          label={type}
                          key={type}
                        />
                      ))}
                    </LayoutGrid>
                  </RadioGroup>
                )}
              />
            )}
          />
        </LayoutGridItem>

        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <FieldWrapper
            fieldId={'scorecardId'}
            label={"Scorecard ID's"}
            fullWidth
            error={!!errors.scoreSeekerOptions?.scorecardId}
            errorMessage={errors.scoreSeekerOptions?.scorecardId?.message}
            renderField={() => (
              <>
                <Grid container spacing={2}>
                  {Object.values(EquifaxEnumsInterfaceScoreCard).map((scorecard) => (
                    <Grid {...breakPoints} key={scorecard}>
                      <Controller
                        name={`scoreSeekerOptions.scorecardId`}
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
      </LayoutGrid>
    </Stack>
  );
};
