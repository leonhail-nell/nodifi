import InfoOutlined from '@mui/icons-material/InfoOutlined';
import { Box, Link, Stack, TextField, ToggleButton, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';
import { TargetMarketDeterminationLink } from '../../constants';
import { BidPreferenceSchemaType } from '../../schemas';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { ToggleButtonField } from '../Forms/ToggleButtonField.component';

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
        <Typography marginBottom={1} variant="h5">
          Preferred Lender Recommendation
        </Typography>
        <Typography>Please provide the rationale for why this is the primary recommendation.</Typography>
      </Box>

      <FieldWrapper
        fieldId={'cost'}
        label="Cost"
        error={!!errors.cost}
        errorMessage={errors.cost?.message}
        renderField={(error) => (
          <TextField
            multiline
            rows={3}
            sx={{ backgroundColor: 'background.paper' }}
            {...register(`cost`)}
            error={error}
            slotProps={{
              htmlInput: {
                maxLength: -1,
              },
            }}
          />
        )}
      />

      <FieldWrapper
        fieldId={'customerStatedPriorities'}
        label="Customer Stated Priorities"
        error={!!errors.customerStatedPriorities}
        errorMessage={errors?.customerStatedPriorities?.message}
        renderField={(error) => (
          <TextField
            multiline
            rows={3}
            {...register(`customerStatedPriorities`)}
            error={error}
            sx={{ backgroundColor: 'background.paper' }}
            slotProps={{
              htmlInput: {
                maxLength: -1,
              },
            }}
          />
        )}
      />

      <FieldWrapper
        fieldId={'customerStatedNeedsAndObjectives'}
        label="Customer Stated Needs and Objectives"
        error={!!errors.customerStatedNeedsAndObjectives}
        errorMessage={errors.customerStatedNeedsAndObjectives?.message}
        renderField={(error) => (
          <TextField
            multiline
            rows={3}
            {...register(`customerStatedNeedsAndObjectives`)}
            error={error}
            sx={{ backgroundColor: 'background.paper' }}
            slotProps={{
              htmlInput: {
                maxLength: -1,
              },
            }}
          />
        )}
      />

      <FieldWrapper
        fieldId={'customerPersonalCircumstances'}
        label="Customer Personal Circumstances"
        error={!!errors.customerPersonalCircumstances}
        errorMessage={errors.customerPersonalCircumstances?.message}
        renderField={(error) => (
          <TextField
            multiline
            rows={3}
            {...register(`customerPersonalCircumstances`)}
            error={error}
            sx={{ backgroundColor: 'background.paper' }}
            slotProps={{
              htmlInput: {
                maxLength: -1,
              },
            }}
          />
        )}
      />

      <FieldWrapper
        fieldId={'otherRationaleOrComments'}
        label="Other Rationale or Comments"
        error={!!errors.otherRationaleOrComments}
        errorMessage={errors.otherRationaleOrComments?.message}
        renderField={(error) => (
          <TextField
            multiline
            rows={3}
            {...register(`otherRationaleOrComments`)}
            error={error}
            sx={{ backgroundColor: 'background.paper' }}
            slotProps={{
              htmlInput: {
                maxLength: -1,
              },
            }}
          />
        )}
      />

      <Typography>
        Does the client fit the
        <Link
          href={TargetMarketDeterminationLink}
          target={'_blank'}
          rel={'noreferrer'}
          underline={'none'}
          color={'inherit'}
        >
          <strong> Target Market Determination </strong>
        </Link>
        for the product?
      </Typography>

      <FieldWrapper
        fieldId="meetsTargetMarketDetermination"
        error={!!errors.meetsTargetMarketDetermination}
        errorMessage={errors.meetsTargetMarketDetermination?.message}
        renderField={(_, id) => (
          <ToggleButtonField
            id={id}
            sx={{ backgroundColor: 'background.paper' }}
            name={'meetsTargetMarketDetermination'}
            control={control}
          >
            <ToggleButton value={true}>Yes</ToggleButton>
            <ToggleButton value={false}>No</ToggleButton>
          </ToggleButtonField>
        )}
      />

      {meetsTargetMarketDetermination === false && (
        <FieldWrapper
          fieldId={'targetMarketOutline'}
          label="Please outline how the customer does not meet the Target Market?"
          error={!!errors.whyCustomerDoesNotMeetTargetMarket}
          errorMessage={errors.whyCustomerDoesNotMeetTargetMarket?.message}
          renderField={(error) => (
            <TextField
              multiline
              sx={{ backgroundColor: 'background.paper' }}
              rows={3}
              {...register(`whyCustomerDoesNotMeetTargetMarket`)}
              error={error}
            />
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
