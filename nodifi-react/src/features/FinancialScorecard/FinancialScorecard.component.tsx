import {
  DeleteDialog,
  FinancialScorecardDescription,
  FinancialScorecardTable,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
} from '@/components';
import {
  FinancialScorecardFormSchemaType,
  financialScorecardFormSchema,
} from '@/components/FinancialScorecard/FinancialScorecard.schema';
import { Modal, NumberOfPeriodsOptions } from '@/constants';
import { useDebounce, useFinancialScorecard, useModal } from '@/hooks';
import { CalculatorsFinancialScorecardEnumsPeriodType } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { DeleteOutline } from '@mui/icons-material';
import { Stack, Typography } from '@mui/material';
import { getYear } from 'date-fns';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';

export const FinancialScorecard = () => {
  const [formState, setFormState] = useState<FinancialScorecardFormSchemaType>();

  const debouncedFormState = useDebounce(formState, 100);

  const methods = useForm<FinancialScorecardFormSchemaType>({
    resolver: zodResolver(financialScorecardFormSchema),
    defaultValues: {
      description: '',
      periodType: CalculatorsFinancialScorecardEnumsPeriodType.Financial,
      numberOfPeriods: NumberOfPeriodsOptions[0],
      toYear: getYear(new Date()).toString(),
      periods: [],
    },
    mode: 'onChange',
  });

  const { watch, handleSubmit } = methods;

  const { data } = useFinancialScorecard(debouncedFormState);

  const [setOpen, setClose, isOpen] = useModal(Modal.FinancialScorecardDelete);

  const handleDelete = useCallback(() => {
    // TODO: implement delete functionality
    setClose();
  }, [setClose]);

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Export',
        variant: 'light',
        onClick: () => {
          // TODO: Implement export functionality
        },
      },
    ];
  }, []);

  useEffect(() => {
    const formWatch = watch(() => {
      handleSubmit((values) => {
        setFormState(values);
      });
    });

    return () => formWatch.unsubscribe();
  }, [watch, handleSubmit]);

  return (
    <PageContainer>
      <PageHeader>
        <PageTitle title="Financial Scorecard" actions={pageActions} />
      </PageHeader>
      <PageContent>
        <FormProvider {...methods}>
          <Stack spacing={2}>
            <FinancialScorecardDescription />
            <FinancialScorecardTable scorecardData={data} />
          </Stack>
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{ text: 'Next', onClick: () => undefined }}
        secondaryAction={{ text: 'Cancel', onClick: () => undefined }}
        tertiaryAction={{
          text: 'Delete',
          buttonProps: { variant: 'text', color: 'error' },
          icon: DeleteOutline,
          onClick: setOpen,
        }}
      />

      <DeleteDialog
        title={'Delete Financial Scorecard'}
        onCancel={setClose}
        onClose={setClose}
        onDelete={handleDelete}
        open={isOpen}
      >
        <Stack spacing={2}>
          <Typography>Are you sure you want to delete this financial scorecard?</Typography>
        </Stack>
      </DeleteDialog>
    </PageContainer>
  );
};
