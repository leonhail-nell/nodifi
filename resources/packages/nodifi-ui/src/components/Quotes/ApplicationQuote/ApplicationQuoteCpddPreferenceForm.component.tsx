import { FieldWrapper, ToggleButtonField } from '@/components';
import { TargetMarketDeterminationLink } from '@/constants';
import { CpddPreferenceSchemaType } from '@/schemas';
import InfoOutlined from '@mui/icons-material/InfoOutlined';
import { Box, Grid, Link, Stack, TextField, ToggleButton, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';

export const ApplicationQuoteCpddPreferenceForm = () => {
  const {
    control,
    formState: { errors },
    register,
    watch,
  } = useFormContext<CpddPreferenceSchemaType>();

  const meetsTargetMarketDetermination = watch('meetsTargetMarketDetermination');

  return (
    <Stack spacing={2}>
      <Box>
        <Typography>Please provide the rationale for why this is the recommendation.</Typography>
      </Box>

      <FieldWrapper
        fieldId={'recommendationReason'}
        label="Recommendation Reason"
        error={!!errors.recommendationReason}
        errorMessage={errors.recommendationReason?.message}
        renderField={(error) => (
          <TextField
            multiline
            rows={3}
            {...register(`recommendationReason`)}
            error={error}
            slotProps={{
              htmlInput: {
                maxLength: -1,
              },
            }}
          />
        )}
      />

      <Box>
        <Grid container spacing={2} alignItems={'center'} justifyContent={'space-between'}>
          <Grid item xs={8}>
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
      </Box>

      {meetsTargetMarketDetermination === false && (
        <FieldWrapper
          fieldId={'targetMarketOutline'}
          label={'Please outline how the customer does not meet the Target Market?'}
          error={!!errors.whyCustomerDoesNotMeetTargetMarket}
          errorMessage={errors.whyCustomerDoesNotMeetTargetMarket?.message}
          renderField={(error) => (
            <TextField multiline rows={3} {...register(`whyCustomerDoesNotMeetTargetMarket`)} error={error} />
          )}
        />
      )}

      <Stack direction={'row'} spacing={1}>
        <InfoOutlined fontSize={'small'} />

        <Typography variant={'small'}>
          <b>Please note:</b> Under broker Design and Distribution Obligations (RG 274) please ensure that you carefully
          consider your client and the product target market when answering this question. If you indicate that the
          client does not meet the target marker, we will provide this reporting directly to the lender in line with our
          distributor obligations under RG 274.
        </Typography>
      </Stack>
    </Stack>
  );
};
