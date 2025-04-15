import { Box, Button, Divider, Stack, TextField, ToggleButton } from '@mui/material';
import { EnumsApplicationsProductType, NodifiEnumApplicantType } from '@nodifi/types';
import { Control, UseFormRegister, useFormState, useWatch } from 'react-hook-form';
import { CreateCoPilotApplicationSchemaType } from '../../schemas/CreateCoPilotApplication.schema';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { ToggleButtonField } from '../Forms/ToggleButtonField.component';

interface CreateCoPilotFormProps {
  control: Control<CreateCoPilotApplicationSchemaType>;
  isLoading: boolean;
  onCreate: () => void;
  register: UseFormRegister<CreateCoPilotApplicationSchemaType>;
}

export const CreateCoPilotForm = ({ control, isLoading, onCreate, register }: CreateCoPilotFormProps) => {
  const { errors } = useFormState({ control });
  const applicantType = useWatch({ control, name: 'applicantType' });

  return (
    <Stack spacing={2}>
      <FieldWrapper
        fieldId={'applicantType'}
        label={'Applicant Type'}
        error={!!errors?.applicantType}
        errorMessage={errors?.applicantType?.message}
        renderField={(_, id) => (
          <ToggleButtonField id={id} name={'applicantType'} control={control} exclusive>
            <ToggleButton value={NodifiEnumApplicantType.Person}>Individual Sole Trader</ToggleButton>
            <ToggleButton value={NodifiEnumApplicantType.Business}>Corporate Entity</ToggleButton>
          </ToggleButtonField>
        )}
      />

      {applicantType === NodifiEnumApplicantType.Person && (
        <>
          <FieldWrapper
            fieldId={'firstName'}
            label={'First Name'}
            error={!!errors.firstName}
            errorMessage={errors.firstName?.message}
            renderField={(error, id) => <TextField id={id} {...register('firstName')} error={error} />}
          />

          <FieldWrapper
            fieldId={'lastName'}
            label={'Last Name'}
            error={!!errors.lastName}
            errorMessage={errors.lastName?.message}
            renderField={(error, id) => <TextField id={id} {...register('lastName')} error={error} />}
          />
        </>
      )}

      {applicantType === NodifiEnumApplicantType.Business && (
        <FieldWrapper
          fieldId={'legalEntityName'}
          label={'Legal Entity Name'}
          error={!!errors.legalEntityName}
          errorMessage={errors.legalEntityName?.message}
          renderField={(error, id) => <TextField id={id} {...register('legalEntityName')} error={error} />}
        />
      )}

      <FieldWrapper
        fieldId={'productType'}
        label={'Loan Type'}
        error={!!errors?.productType}
        errorMessage={errors?.productType?.message}
        renderField={(_, id) => (
          <ToggleButtonField id={id} name={'productType'} control={control} exclusive>
            <ToggleButton value={EnumsApplicationsProductType.ChattelMortgageSSA}>Secured</ToggleButton>
            <ToggleButton value={EnumsApplicationsProductType.BusinessFunding}>Unsecured</ToggleButton>
          </ToggleButtonField>
        )}
      />

      <Divider />

      <Box display={'flex'} justifyContent={'flex-end'}>
        <Button variant={'contained'} onClick={onCreate} loading={isLoading}>
          Create Application
        </Button>
      </Box>
    </Stack>
  );
};
