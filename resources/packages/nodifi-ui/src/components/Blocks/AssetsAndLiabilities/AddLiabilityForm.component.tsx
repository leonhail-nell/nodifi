import { LiabilityForm, PageActions } from '@/components';
import { useCreateLiability } from '@/hooks';
import { useNotifications } from '@/providers';
import { AssetsAndLiabilitiesLiabilityFormSchemaType, assetsAndLiabilitiesLiabilityFormSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { useCallback, useEffect } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

type AddLiabilityFormProps = {
  kind: string;
  applicants: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
  household?: boolean;
};

export const AddLiabilityForm = ({ kind, applicants, household = false }: AddLiabilityFormProps) => {
  const navigate = useNavigate();
  const { application, person } = useParams();
  const { mutate: addLiability } = useCreateLiability();
  const { addNotification } = useNotifications();

  const methods = useForm<AssetsAndLiabilitiesLiabilityFormSchemaType>({
    resolver: zodResolver(assetsAndLiabilitiesLiabilityFormSchema),
    defaultValues: {
      assignedTo: [person],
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
    },
    mode: 'onBlur',
  });
  const { setValue, handleSubmit } = methods;

  const handleSave = useCallback(() => {
    if (!application) return;

    handleSubmit(
      (data) =>
        addLiability(
          {
            application,
            data,
          },
          {
            onSuccess: () => navigate('../'),
            onError: () => addNotification({ title: 'Failed to create liability', severity: 'error' }),
          }
        ),
      (errors) => console.warn('Form errors:', errors)
    )();
  }, [addLiability, addNotification, application, handleSubmit, navigate]);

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
        <LiabilityForm kind={kind} applicants={applicants} />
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
