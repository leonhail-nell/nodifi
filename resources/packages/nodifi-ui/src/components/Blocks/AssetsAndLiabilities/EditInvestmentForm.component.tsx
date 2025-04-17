import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { NodifiEnumKindsAsset } from '@nodifi/types';
import { useCallback, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import {
  useApplicationType,
  useDeleteAsset,
  useGetUnmappedLiabilities,
  useInvestmentProperty,
  useUpdateInvestmentProperty,
} from '../../../hooks';
import { useNotifications } from '../../../providers';
import {
  AssetsAndLiabilitiesPropertyInvestmentFormSchemaType,
  assetsAndLiabilitiesPropertyInvestmentFormSchema,
} from '../../../schemas';
import { DeleteDialog } from '../../common/DeleteDialog.component';
import { PageActions } from '../../common/Page/PageActions.component';
import { PropertyInvestmentForm } from './PropertyInvestmentForm.component';

type EditInvestmentFormProps = {
  applicants: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
  backButtonProps: {
    to: string;
  };
};

export const EditInvestmentForm = ({ applicants, backButtonProps }: EditInvestmentFormProps) => {
  const navigate = useNavigate();
  const { application, asset } = useParams();
  const { isCommercial: isCommercialLending } = useApplicationType();
  const { data, isSuccess } = useInvestmentProperty(application, asset, { useErrorBoundary: true });
  const { data: unmappedLiabilities } = useGetUnmappedLiabilities(application, NodifiEnumKindsAsset.InvestmentProperty);
  const { mutate: updateInvestmentProperty, isLoading: updateInvestmentPropertyIsLoading } =
    useUpdateInvestmentProperty();
  const { addNotification } = useNotifications();
  const [open, setOpen] = useState(false);
  const { mutate: deleteAsset, isLoading: deleteAssetIsLoading } = useDeleteAsset();

  const methods = useForm<AssetsAndLiabilitiesPropertyInvestmentFormSchemaType>({
    resolver: zodResolver(assetsAndLiabilitiesPropertyInvestmentFormSchema),
    defaultValues: {
      assignedTo: [],
      value: '',
      address: {
        placeId: undefined,
        streetNumber: '',
        streetName: '',
        streetType: '',
        suburb: '',
        state: '',
        postcode: '',
        fullAddress: undefined,
      },
      liabilities: [],
      income: null,
    },
    mode: 'onBlur',
    ...(isSuccess && { values: data }),
  });
  const { handleSubmit } = methods;

  const handleDelete = useCallback(() => {
    if (!application || !asset) return;

    deleteAsset(
      { application, asset },
      {
        onSuccess: () => navigate(backButtonProps.to),
        onError: () =>
          addNotification({
            title: 'Failed to delete asset',
            severity: 'error',
          }),
      }
    );
  }, [addNotification, application, asset, backButtonProps.to, deleteAsset, navigate]);

  const handleSave = useCallback(
    ({ resetForm }: { resetForm: boolean }) => {
      if (!application || !asset) return;

      handleSubmit(
        (data) => {
          updateInvestmentProperty(
            {
              application,
              asset,
              data,
            },
            {
              onSuccess: () => {
                addNotification({ title: 'Successfully asset updated', severity: 'success' });

                if (resetForm) {
                  navigate('../../../create');
                } else {
                  navigate(backButtonProps.to);
                }
              },
              onError: () =>
                addNotification({
                  title: 'Failed to add asset',
                  severity: 'error',
                }),
            }
          );
        },
        (errors) => console.error('Form errors:', errors)
      )();
    },
    [application, asset, handleSubmit, updateInvestmentProperty, navigate, backButtonProps.to, addNotification]
  );

  return (
    <Stack height={'100%'}>
      <FormProvider {...methods}>
        <PropertyInvestmentForm applicants={applicants} unmappedLiabilities={unmappedLiabilities} />
      </FormProvider>

      <DeleteDialog
        open={open}
        title={'Delete Asset?'}
        description="Are you sure you want to delete this asset from the application?"
        onDelete={handleDelete}
        isLoading={deleteAssetIsLoading}
        onClose={() => setOpen(false)}
        onCancel={() => setOpen(false)}
      />

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: () => handleSave({ resetForm: false }),
          buttonProps: {
            loading: updateInvestmentPropertyIsLoading,
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate(backButtonProps.to),
        }}
        tertiaryAction={{
          text: 'Delete',
          buttonProps: {
            variant: 'text',
            color: 'error',
          },
          onClick: () => setOpen(true),
        }}
        {...(!isCommercialLending && {
          quaternaryAction: {
            text: 'Save & New',
            onClick: () => handleSave({ resetForm: true }),
            buttonProps: { loading: updateInvestmentPropertyIsLoading },
          },
        })}
      />
    </Stack>
  );
};
