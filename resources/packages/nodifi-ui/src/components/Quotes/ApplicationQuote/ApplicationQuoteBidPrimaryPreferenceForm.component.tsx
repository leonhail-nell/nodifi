import { FieldWrapper, ToggleButtonField } from '@/components';
import { BidPreferenceSchemaType } from '@/schemas';
import { EnablementQuotesEnumsClientRecommendationReason } from '@/types/enums';
import { InfoOutlined } from '@mui/icons-material';
import { Autocomplete, Box, Grid, Stack, TextField, ToggleButton, Typography } from '@mui/material';
import { t } from 'i18next';
import { Controller, useFormContext } from 'react-hook-form';

export const ApplicationQuoteBidPrimaryPreferenceForm = () => {
  const {
    formState: { errors },
    register,
    control,
    watch,
  } = useFormContext<BidPreferenceSchemaType>();

  const meetsTargetMarketDetermination = watch('meetsTargetMarketDetermination');

  return (
    <Stack spacing={2}>
      <Box>
        <Typography marginBottom={1} variant="h4">
          Primary Lender Recommendation
        </Typography>
        <Typography>Please provide the rationale for why this is the primary recommendation.</Typography>
      </Box>

      <FieldWrapper
        fieldId={'cost'}
        label="Cost"
        error={!!errors.cost}
        errorMessage={errors.cost?.message}
        renderField={(error) => <TextField multiline rows={3} {...register(`cost`)} error={error} />}
      />

      <FieldWrapper
        fieldId={'customerStatedPriorities'}
        label="Customer Stated Priorities"
        error={!!errors.customerStatedPriorities}
        errorMessage={errors?.customerStatedPriorities?.message}
        renderField={(error) => (
          <TextField multiline rows={3} {...register(`customerStatedPriorities`)} error={error} />
        )}
      />

      <FieldWrapper
        fieldId={'customerStatedNeedsAndObjectives'}
        label="Customer Stated Needs and Objectives"
        error={!!errors.customerStatedNeedsAndObjectives}
        errorMessage={errors.customerStatedNeedsAndObjectives?.message}
        renderField={(error) => (
          <TextField multiline rows={3} {...register(`customerStatedNeedsAndObjectives`)} error={error} />
        )}
      />

      <FieldWrapper
        fieldId={'customerPersonalCircumstances'}
        label="Customer Personal Circumstances"
        error={!!errors.customerPersonalCircumstances}
        errorMessage={errors.customerPersonalCircumstances?.message}
        renderField={(error) => (
          <TextField multiline rows={3} {...register(`customerPersonalCircumstances`)} error={error} />
        )}
      />

      <FieldWrapper
        fieldId={'otherRationaleOrComments'}
        label="Other Rationale or Comments"
        error={!!errors.otherRationaleOrComments}
        errorMessage={errors.otherRationaleOrComments?.message}
        renderField={(error) => (
          <TextField multiline rows={3} {...register(`otherRationaleOrComments`)} error={error} />
        )}
      />

      <Box>
        <Grid container spacing={2}>
          <Grid item xs={8}>
            <Typography>
              Does the client fit the <strong>Target Market Determination</strong> for the product?
            </Typography>
          </Grid>
          <Grid item xs={4}>
            <FieldWrapper
              fieldId="meetsTargetMarketDetermination"
              error={!!errors.meetsTargetMarketDetermination}
              errorMessage={errors.meetsTargetMarketDetermination?.message}
              renderField={(_, id) => (
                <ToggleButtonField id={id} name={'meetsTargetMarketDetermination'} control={control}>
                  <ToggleButton value={true}>Yes</ToggleButton>
                  <ToggleButton value={false}>No</ToggleButton>
                </ToggleButtonField>
              )}
            />
          </Grid>
        </Grid>

        <FieldWrapper
          fieldId={'recommendationReason'}
          label="Why have you recommended this product to the client?"
          error={!!errors.recommendationReason}
          errorMessage={errors.recommendationReason?.message}
          renderField={(error, id) => (
            <Controller
              control={control}
              name={'recommendationReason'}
              render={({ field: { ref, value, onChange, ...field } }) => (
                <Autocomplete
                  id={id}
                  onChange={(_, option) => onChange(option)}
                  disableClearable
                  value={value}
                  getOptionLabel={(option) => t(option, { ns: 'recommendationReason' })}
                  isOptionEqualToValue={(option, value) => option === value}
                  options={Object.values(EnablementQuotesEnumsClientRecommendationReason)}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                  {...field}
                />
              )}
            />
          )}
        />
      </Box>

      {!meetsTargetMarketDetermination && (
        <FieldWrapper
          fieldId={'targetMarketOutline'}
          label="Please outline how the customer does not meet the Target Market?"
          error={!!errors.whyCustomerDoesNotMeetTargetMarket}
          errorMessage={errors.whyCustomerDoesNotMeetTargetMarket?.message}
          renderField={(error) => (
            <TextField multiline rows={3} {...register(`whyCustomerDoesNotMeetTargetMarket`)} error={error} />
          )}
        />
      )}

      <Stack direction="row" spacing={2}>
        <InfoOutlined color="info" fontSize="small" />
        <Typography variant="small">
          <strong>Please note:</strong> Under broker Design and Distribution Obligations (RG 274) please ensure that you
          carefully consider your client and the product target market when answering this question. If you indicate
          that the client does not meet the target marker, we will provide this reporting directly to the lender in line
          with our distributor obligations under RG 274.
        </Typography>
      </Stack>
    </Stack>
  );
};
