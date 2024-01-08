import { AdditionalInformationSchemaType, FieldWrapper, LayoutGrid, MaskedNumberField } from '@/components';
import { MonthYearField } from '@/components/Forms/MonthYearField/MonthYearField.component';
import { TextField } from '@mui/material';
import { add } from 'date-fns';
import { useFormContext } from 'react-hook-form';

export const OtherEquipment = () => {
  const {
    formState: { errors },
    register,
    control,
  } = useFormContext<{ additionalInformation: AdditionalInformationSchemaType }>();

  return (
    <LayoutGrid columnSpacing={3} rowSpacing={1} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
      <FieldWrapper
        fieldId={'serialNumber'}
        label={'Serial Number'}
        error={!!errors.additionalInformation?.serialNumber}
        errorMessage={errors.additionalInformation?.serialNumber?.message}
        renderField={(error) => (
          <TextField id={'serialNumber'} error={error} {...register('additionalInformation.serialNumber')} />
        )}
      />
      <FieldWrapper
        fieldId={'buildDate'}
        label={'Build Date'}
        error={!!errors.additionalInformation?.buildDate}
        errorMessage={errors.additionalInformation?.buildDate?.message}
        renderField={(error) => (
          <MonthYearField
            id={'buildDate'}
            name={'additionalInformation.buildDate'}
            control={control}
            error={error}
            maxDate={add(new Date(), { years: 1 })}
          />
        )}
      />
      <FieldWrapper
        fieldId={'hours'}
        label={'Hours'}
        error={!!errors.additionalInformation?.hours}
        errorMessage={errors.additionalInformation?.hours?.message}
        renderField={(error) => (
          <MaskedNumberField
            id={'hours'}
            name={'additionalInformation.hours'}
            control={control}
            error={error}
            suffix="km"
          />
        )}
      />
    </LayoutGrid>
  );
};
