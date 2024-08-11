import { AssetAndLiabilityForm, PageActions } from '@/components';
import { useCreateAssetWithLiability } from '@/hooks';
import { useNotifications } from '@/providers';
import {
  AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType,
  assetsAndLiabilitiesAssetAndLiabilityFormSchema,
} from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { useCallback, useEffect } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export type AddAssetAndLiabilityFormProps = {
  kind: string;
  applicants: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
  liability?: string;
  household?: boolean;
};

export const AddAssetAndLiabilitiesForm = ({
  kind,
  applicants,
  liability,
  household = false,
}: AddAssetAndLiabilityFormProps) => {
  const navigate = useNavigate();
  const { application, person } = useParams();
  const { mutate: createAssetWithLiability } = useCreateAssetWithLiability();
  const { addNotification } = useNotifications();

  const methods = useForm<AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType>({
    resolver: zodResolver(assetsAndLiabilitiesAssetAndLiabilityFormSchema),
    defaultValues: {
      assignedTo: [person],
      kind,
      value: '',
      description: '',
      year: null,
      make: '',
      model: '',
      liability: liability
        ? {
            kind: liability,
            description: '',
            amountOwing: '',
            creditLimit: '',
            amountFinanced: '',
            financialInstitution: null,
            otherInstitution: '',
            toBePaidOut: null,
            paymentAmount: '',
            paymentFrequency: null,
          }
        : null,
    },
    mode: 'onBlur',
  });
  const { setValue, handleSubmit, watch } = methods;

  const liabilityWatcher = watch('liability');

  const handleSave = useCallback(() => {
    if (!application) return;

    handleSubmit(
      (data) => {
        createAssetWithLiability(
          {
            application,
            data,
          },
          {
            onSuccess: () => navigate('../'),
            onError: () =>
              addNotification({
                title: 'Failed to add asset',
                severity: 'error',
              }),
          }
        );
      },
      (errors) => console.warn('Form errors:', errors)
    )();
  }, [addNotification, application, createAssetWithLiability, handleSubmit, navigate]);

  const handleRemoveLiability = useCallback(() => {
    setValue('liability', null);
  }, [setValue]);

  const handleAddLiability = useCallback(
    (kind?: string) => {
      if (!kind) return;

      setValue('liability', {
        kind,
        description: '',
        amountOwing: '',
        creditLimit: '',
        amountFinanced: '',
        financialInstitution: null,
        otherInstitution: '',
        toBePaidOut: null,
        paymentAmount: '',
        paymentFrequency: null,
      });
    },
    [setValue]
  );

  useEffect(() => {
    if (household) {
      setValue(
        'assignedTo',
        applicants.map((applicant) => applicant.entity.id)
      );
    }
  }, [applicants, household, setValue]);

  return (
    <Stack height={'100%'}>
      <FormProvider {...methods}>
        <AssetAndLiabilityForm
          kind={kind}
          applicants={applicants}
          household={household}
          liability={liabilityWatcher?.kind}
          onClickAddLiability={handleAddLiability}
          onClickRemoveLiability={handleRemoveLiability}
        />
      </FormProvider>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate('../'),
        }}
      />
    </Stack>
  );
};
