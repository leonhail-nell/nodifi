import { FieldWrapper, ToggleButtonField } from '@/components/Forms';
import { CreateCoPilotApplicationSchemaType } from '@/schemas/CreateCoPilotApplication.schema';
import { EnumsApplicationsApplicationFormType, NodifiEnumValuesLoanType } from '@/types/enums';
import { Box, Button, Divider, Stack, ToggleButton } from '@mui/material';
import { Control, useFormState } from 'react-hook-form';

interface CreateCoPilotFormProps {
  control: Control<CreateCoPilotApplicationSchemaType>;
  onCreate: () => void;
}

export const CreateCoPilotForm = ({ control, onCreate }: CreateCoPilotFormProps) => {
  const { errors } = useFormState({ control });

  return (
    <Stack spacing={2}>
      <FieldWrapper
        fieldId={'applicantType'}
        label={'Applicant Type'}
        error={!!errors?.applicantType}
        errorMessage={errors?.applicantType?.message}
        renderField={() => (
          <ToggleButtonField id={'applicantType'} name={'applicantType'} control={control} exclusive>
            <ToggleButton value={EnumsApplicationsApplicationFormType.Individual}>Individual Sole Trader</ToggleButton>
            <ToggleButton value={EnumsApplicationsApplicationFormType.Business}>Corporate Entity</ToggleButton>
          </ToggleButtonField>
        )}
      />

      <FieldWrapper
        fieldId={'loanType'}
        label={'Loan Type'}
        error={!!errors?.loanType}
        errorMessage={errors?.loanType?.message}
        renderField={() => (
          <ToggleButtonField id={'loanType'} name={'loanType'} control={control} exclusive>
            <ToggleButton value={NodifiEnumValuesLoanType.AssetFinance}>Secured</ToggleButton>
            <ToggleButton value={NodifiEnumValuesLoanType.Unsecured}>Unsecured</ToggleButton>
          </ToggleButtonField>
        )}
      />

      <Divider />

      <Box display={'flex'} justifyContent={'flex-end'}>
        <Button variant={'contained'} onClick={onCreate}>
          Create Application
        </Button>
      </Box>
    </Stack>
  );
};
