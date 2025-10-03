import { zodResolver } from '@hookform/resolvers/zod';
import { TextField } from '@mui/material';
import { EnablementDirectIntegrationsEnumsLenderSpecificForm } from '@nodifi/types';
import { useEffect } from 'react';
import { useForm } from 'react-hook-form';
import { useLenderSpecificForm } from '../../../../hooks';
import { pepperConsumerSchema, PepperConsumerSchemaType } from '../../../../schemas/LenderSpecificData.schema';
import { LenderSpecificFormProps } from '../../../../types';
import { FieldWrapper } from '../../../Forms/FieldWrapper/FieldWrapper.component';

export const PepperConsumerForm = ({ setHandleSubmit }: LenderSpecificFormProps) => {
  const { data } = useLenderSpecificForm(EnablementDirectIntegrationsEnumsLenderSpecificForm.PepperConsumer);

  const {
    formState: { errors },
    register,
    handleSubmit,
  } = useForm<PepperConsumerSchemaType>({
    resolver: zodResolver(pepperConsumerSchema),
    mode: 'onBlur',
    defaultValues: {
      example: '',
    },
    values: data && {
      example: data.example,
    },
  });

  useEffect(() => setHandleSubmit(handleSubmit), [setHandleSubmit, handleSubmit]);

  return (
    <FieldWrapper
      fieldId={'example'}
      label={'Example'}
      error={!!errors?.example}
      errorMessage={errors?.example?.message}
      renderField={(error) => <TextField id={'example'} {...register('example')} error={error} />}
    />
  );
};
