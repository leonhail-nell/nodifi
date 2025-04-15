import {
  Autocomplete,
  Checkbox,
  FormControlLabel,
  Radio,
  RadioGroup,
  Stack,
  TextField,
  Typography,
} from '@mui/material';
import Grid from '@mui/material/Grid2';
import { EquifaxEnumsFormRequestPermissionType, EquifaxEnumsInterfaceScoreCard } from '@nodifi/types';
import { useCallback, useEffect } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { EquifaxConsumerAccountTypeOptions } from '../../constants';
import { EquifaxReportsScoreSeekerOptionsSchemaType } from '../../schemas';
import { LayoutGrid, LayoutGridProps } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

const MAX_SELECTED_SCORECARD = 3;

export type EquifaxReportsScoreSeekerOptions = {
  scoreSeekerOptions: EquifaxReportsScoreSeekerOptionsSchemaType;
};

export interface EquifaxReportsScoreSeekerOptionsProps {
  breakPoints?: LayoutGridProps['breakPoints'];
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

  const scorecardId = watch('scoreSeekerOptions.scorecardId');
  const permissionType = watch('scoreSeekerOptions.permissionType');

  const disableScorecard = useCallback(
    (name: string): boolean => {
      if (
        permissionType === EquifaxEnumsFormRequestPermissionType.CommercialConsumer &&
        name === EquifaxEnumsInterfaceScoreCard.OneScore
      ) {
        return true;
      }
      if (scorecardId.length < MAX_SELECTED_SCORECARD) {
        return false;
      }
      return !scorecardId.includes(name);
    },
    [scorecardId, permissionType]
  );

  useEffect(() => {
    if (
      permissionType === EquifaxEnumsFormRequestPermissionType.CommercialConsumer &&
      scorecardId.includes(EquifaxEnumsInterfaceScoreCard.OneScore)
    ) {
      setValue(
        'scoreSeekerOptions.scorecardId',
        scorecardId.filter((score) => score !== EquifaxEnumsInterfaceScoreCard.OneScore)
      );
    }
  }, [setValue, permissionType, scorecardId]);

  return (
    <Stack>
      <LayoutGrid spacing={2} breakPoints={breakPoints}>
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
                  value={EquifaxConsumerAccountTypeOptions.find((o) => o.value === value) ?? null}
                  isOptionEqualToValue={(option, value) => option.value === value.value}
                  options={EquifaxConsumerAccountTypeOptions}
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
          error={!!errors.scoreSeekerOptions?.enquiryAmount}
          errorMessage={errors.scoreSeekerOptions?.enquiryAmount?.message}
          renderField={(error) => (
            <CurrencyField name="scoreSeekerOptions.enquiryAmount" control={control} error={error} placeholder="0" />
          )}
        />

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
                      {[
                        EquifaxEnumsFormRequestPermissionType.ConsumerCommercial,
                        EquifaxEnumsFormRequestPermissionType.CommercialConsumer,
                      ].map((type) => (
                        <FormControlLabel value={type} control={<Radio />} label={type} key={type} />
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
                            disabled={disableScorecard(scorecard)}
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
