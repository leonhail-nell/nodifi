import {
  CurrencyField,
  EquifaxReportsScoreSeekerOptionsSchemaType,
  FieldWrapper,
  LayoutGrid,
  LayoutGridItem,
} from '@/components';
import {
  EquifaxPermissionTypeEnum,
  EquifaxScorecardIDsEnum,
  consentAndReportOptionsOptions,
  equifaxConsumerAccountTypeOptions,
} from '@/types';
import { EquifaxEnumsScoreSeekerReportType, TypeOfEquifaxEnumsScoreSeekerReportType } from '@/types/enums';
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
import { useCallback, useMemo } from 'react';
import { Controller, useFormContext } from 'react-hook-form';

const MAX_SELECTED_SCORECARD = 3;

export type EquifaxReportsScoreSeekerOptions = {
  scoreSeekerOptions: EquifaxReportsScoreSeekerOptionsSchemaType;
};

export interface EquifaxReportsScoreSeekerOptionsProps {
  isScoreseeker: boolean;
}

export const EquifaxReportsScoreSeekerOptions = ({ isScoreseeker = true }: EquifaxReportsScoreSeekerOptionsProps) => {
  const {
    formState: { errors },
    setValue,
    control,
    watch,
  } = useFormContext<{
    scoreSeekerOptions: EquifaxReportsScoreSeekerOptionsSchemaType;
  }>();

  const reportType = watch('scoreSeekerOptions.reportType');
  const scorecardIds = watch('scoreSeekerOptions.scorecardIds');
  const amountRequired = watch('scoreSeekerOptions.amountRequired');
  const accountType = watch('scoreSeekerOptions.accountType');
  const permissionType = watch('scoreSeekerOptions.permissionType');
  const consentAndReportOptions = watch('scoreSeekerOptions.consentAndReportOptions');

  const isBehavioural = useCallback(
    (type: TypeOfEquifaxEnumsScoreSeekerReportType) => EquifaxEnumsScoreSeekerReportType.Behavioural === type,
    []
  );

  const handleReportTypeChange = useCallback(
    (type: TypeOfEquifaxEnumsScoreSeekerReportType) => {
      setValue('scoreSeekerOptions', {
        reportType: type,
        amountRequired: isBehavioural(type) ? '' : amountRequired,
        accountType: accountType,
        permissionType: isBehavioural(type) ? EquifaxPermissionTypeEnum.ConsumerCommercial : permissionType,
        scorecardIds: isBehavioural(type)
          ? [EquifaxScorecardIDsEnum.OneScore, EquifaxScorecardIDsEnum.Comprehensive]
          : [
              EquifaxScorecardIDsEnum.OneScore,
              EquifaxScorecardIDsEnum.Comprehensive,
              EquifaxScorecardIDsEnum.NegativeData,
            ],
        consentAndReportOptions: consentAndReportOptions,
      });
    },
    [setValue, isBehavioural, amountRequired, accountType, permissionType, consentAndReportOptions]
  );

  const checkScorecard = useCallback(
    (name: string): boolean => {
      if (isBehavioural(reportType)) {
        return true;
      }
      if (scorecardIds.length < MAX_SELECTED_SCORECARD) {
        return false;
      }
      return !scorecardIds.includes(name);
    },
    [reportType, scorecardIds, isBehavioural]
  );

  const showAccountTypeAndAmountRequired = useMemo(() => {
    if (!isScoreseeker) return true;
    return reportType === EquifaxEnumsScoreSeekerReportType.WhatIf;
  }, [isScoreseeker, reportType]);

  return (
    <Stack>
      <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
        {isScoreseeker && (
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
                    onChange={(_e, d) => {
                      onChange(d);
                      handleReportTypeChange(d);
                    }}
                    exclusive
                    fullWidth
                  >
                    {Object.values(EquifaxEnumsScoreSeekerReportType).map((option) => (
                      <ToggleButton sx={{ flexGrow: 1 }} value={option} key={option}>
                        {option}
                      </ToggleButton>
                    ))}
                  </ToggleButtonGroup>
                )}
              />
            )}
          />
        )}

        {isScoreseeker && <LayoutGridItem sx={{ display: { xs: 'none', sm: 'block', md: 'none' } }} />}

        {showAccountTypeAndAmountRequired && (
          <FieldWrapper
            fieldId="accountType"
            label="Account Type"
            error={!!errors.scoreSeekerOptions?.accountType}
            errorMessage={errors.scoreSeekerOptions?.accountType?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name="scoreSeekerOptions.accountType"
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

        {showAccountTypeAndAmountRequired && (
          <FieldWrapper
            fieldId="amountRequired"
            label="Amount Required"
            error={!!errors.scoreSeekerOptions?.amountRequired}
            errorMessage={errors.scoreSeekerOptions?.amountRequired?.message}
            renderField={(error) => (
              <CurrencyField name="scoreSeekerOptions.amountRequired" control={control} error={error} />
            )}
          />
        )}

        {isScoreseeker && (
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
                      <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
                        {Object.values(EquifaxPermissionTypeEnum).map((type) => (
                          <FormControlLabel
                            value={type}
                            disabled={isBehavioural(reportType)}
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
        )}

        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <FieldWrapper
            fieldId={'scorecardIds'}
            label={"Scorecard ID's"}
            fullWidth
            error={!!errors.scoreSeekerOptions?.scorecardIds}
            errorMessage={errors.scoreSeekerOptions?.scorecardIds?.message}
            renderField={() => (
              <>
                <Grid container spacing={2}>
                  {Object.values(EquifaxScorecardIDsEnum).map((scorecard) => (
                    <Grid xs={12} sm={6} md={3}>
                      <Controller
                        name={`scoreSeekerOptions.scorecardIds`}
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

        {!isScoreseeker && (
          <LayoutGridItem breakPoints={{ xs: 12 }}>
            <FieldWrapper
              fieldId={'consentAndReportOptions'}
              label={'Consent and Report Options'}
              fullWidth
              error={!!errors.scoreSeekerOptions?.consentAndReportOptions}
              errorMessage={errors.scoreSeekerOptions?.consentAndReportOptions?.message}
              renderField={() => (
                <>
                  {consentAndReportOptionsOptions.map((option) => (
                    <Controller
                      name={`scoreSeekerOptions.consentAndReportOptions`}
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
        )}
      </LayoutGrid>
    </Stack>
  );
};
