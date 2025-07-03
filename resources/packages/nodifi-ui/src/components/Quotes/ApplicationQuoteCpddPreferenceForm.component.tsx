import InfoOutlined from '@mui/icons-material/InfoOutlined';
import { Link, Stack, TextField, ToggleButton, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';
import { TargetMarketDeterminationLink } from '../../constants';
import { CpddPreferenceSchemaType } from '../../schemas';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { ToggleButtonField } from '../Forms/ToggleButtonField.component';

export const ApplicationQuoteCpddPreferenceForm = () => {
  const {
    control,
    formState: { errors },
    register,
    watch,
  } = useFormContext<CpddPreferenceSchemaType>();

  const meetsTargetMarketDetermination = watch('meetsTargetMarketDetermination');

  return (
    <Stack spacing={1}>
      <Typography variant={'h5'}>Preferred Lender Recommendation</Typography>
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
          label={'Please outline how the customer does not meet the Target Market?'}
          error={!!errors.whyCustomerDoesNotMeetTargetMarket}
          errorMessage={errors.whyCustomerDoesNotMeetTargetMarket?.message}
          renderField={(error) => (
            <TextField
              multiline
              rows={3}
              sx={{ backgroundColor: 'background.paper' }}
              {...register(`whyCustomerDoesNotMeetTargetMarket`)}
              error={error}
            />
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
