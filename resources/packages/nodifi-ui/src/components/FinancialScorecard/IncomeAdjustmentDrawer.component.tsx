import { zodResolver } from '@hookform/resolvers/zod';
import Add from '@mui/icons-material/Add';
import Delete from '@mui/icons-material/Delete';
import { Box, Button, Divider, IconButton, Stack, TextField, Typography } from '@mui/material';
import { createId } from '@nodifi/utils';
import { useCallback } from 'react';
import { FormProvider, useFieldArray, useForm, useFormContext } from 'react-hook-form';
import { Modal } from '../../constants';
import { useModal } from '../../hooks';
import { IncomeExpenseAdjustmentSchemaType, incomeExpenseAdjustmentSchema } from '../../schemas';
import { BaseDrawer } from '../common/BaseDrawer/BaseDrawer.component';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

interface IIncomeAdjustmentDrawer {
  onCancel: (data: IncomeExpenseAdjustmentSchemaType['incomeAdjustments']) => void;
  onDelete: (id: string) => void;
  onClose?: () => void;
  incomeAdjustments?: IncomeExpenseAdjustmentSchemaType['incomeAdjustments'];
  periods?: { year: string }[];
}

export const IncomeAdjustmentDrawer = ({
  onCancel,
  onDelete,
  incomeAdjustments = [],
  periods = [],
}: IIncomeAdjustmentDrawer) => {
  const [, close, isOpen] = useModal(Modal.IncomeExpenseAdjustmentDrawer);

  const methods = useForm<IncomeExpenseAdjustmentSchemaType>({
    resolver: zodResolver(incomeExpenseAdjustmentSchema),
    defaultValues: {
      incomeAdjustments,
    },
    values: {
      incomeAdjustments,
    },
    mode: 'onBlur',
  });
  const { register, handleSubmit } = methods;

  const { fields, append, remove } = useFieldArray({
    control: methods.control,
    name: 'incomeAdjustments',
    keyName: '_id',
  });

  const handleCancel = () => {
    handleSubmit(
      (data) => {
        onCancel?.(data.incomeAdjustments);
        close();
      },
      (errors) => console.error('Form errors:', errors)
    )();
  };

  const handleAddAdjustment = useCallback(() => {
    append({
      id: createId(),
      description: '',
      periods: periods.map((period) => ({
        year: period.year,
        amount: '',
      })),
    });
  }, [append, periods]);

  const handleDeleteAdjustment = useCallback(
    (index: number, id: string) => {
      onDelete?.(id);
      remove(index);
    },
    [onDelete, remove]
  );

  return (
    <BaseDrawer
      title={'Income and Expense Adjustments'}
      open={isOpen}
      onClose={close}
      secondaryAction={{
        text: 'Close',
        onClick: handleCancel,
      }}
      PaperProps={{ sx: { overflow: 'hidden', width: { xs: '100%', sm: '95%', md: '80%', lg: '35%', xl: '35%' } } }}
    >
      <FormProvider {...methods}>
        <Stack spacing={3} divider={<Divider />}>
          {fields.map((field, index) => (
            <Stack spacing={1} direction={'column'} key={field.id}>
              <FieldWrapper
                fieldId={'description'}
                label={'Description'}
                disableHelperText
                renderField={(_, id) => (
                  <Stack spacing={2} direction={'row'}>
                    <TextField id={id} fullWidth {...register(`incomeAdjustments.${index}.description`)} />

                    <IconButton sx={{ marginBottom: 0.5 }} onClick={() => handleDeleteAdjustment(index, field.id)}>
                      <Delete color={'error'} />
                    </IconButton>
                  </Stack>
                )}
              />

              <Box padding={2} sx={(theme) => ({ backgroundColor: theme.palette.grey[50] })}>
                <Stack spacing={1.5}>
                  <AdjustmentAmountRow periods={periods} parentIndex={index} />
                </Stack>
              </Box>
            </Stack>
          ))}

          <Box>
            <Button
              startIcon={<Add />}
              variant={'contained'}
              onClick={handleAddAdjustment}
              size={'small'}
              color={'info'}
            >
              Adjustment
            </Button>
          </Box>
        </Stack>
      </FormProvider>
    </BaseDrawer>
  );
};

const AdjustmentAmountRow = ({ parentIndex }: { periods: { year: string }[]; parentIndex: number }) => {
  const { control } = useFormContext<IncomeExpenseAdjustmentSchemaType>();

  const { fields } = useFieldArray({
    control,
    name: `incomeAdjustments.${parentIndex}.periods`,
  });

  return fields.map((field, fieldIndex) => (
    <Stack key={field.id} direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
      <Typography variant={'body2'}>{field.year}</Typography>

      <CurrencyField
        allowNegative
        control={control}
        name={`incomeAdjustments.${parentIndex}.periods.${fieldIndex}.amount`}
        sx={(theme) => ({
          backgroundColor: theme.palette.common.white,
        })}
      />
    </Stack>
  ));
};
