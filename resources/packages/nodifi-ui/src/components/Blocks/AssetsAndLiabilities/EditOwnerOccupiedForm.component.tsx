import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { NodifiEnumKindsAsset } from '@nodifi/types';
import { useCallback, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import {
  useApplicationType,
  useDeleteAsset,
  useGetUnmappedLiabilities,
  useOwnerOccupiedProperty,
  useUpdateOwnerOccupiedProperty,
} from '../../../hooks';
import { useNotifications, usePlatformContext } from '../../../providers';
import {
  AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType,
  assetsAndLiabilitiesMortgageOwnerOccupiedFormSchema,
} from '../../../schemas';
import { DeleteDialog } from '../../common/DeleteDialog.component';
import { PageActions } from '../../common/Page/PageActions.component';
import { MortgageOwnerOccupiedForm } from './MortgageOwnerOccupiedForm.component';

type EditOwnerOccupiedFormProps = {
  applicants: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
  backButtonProps: {
    to: string;
  };
};

export const EditOwnerOccupiedForm = ({ applicants, backButtonProps }: EditOwnerOccupiedFormProps) => {
  const navigate = useNavigate();
  const { application, asset } = useParams();
  const { isCommercial: isCommercialLending } = useApplicationType();
  const { isCustomerPortal } = usePlatformContext();
  const { data, isSuccess } = useOwnerOccupiedProperty(application, asset, { useErrorBoundary: true });
  const { data: unmappedLiabilities } = useGetUnmappedLiabilities(application, NodifiEnumKindsAsset.OwnerOccupied);
  const { mutate: updateOwnerOccupiedProperty, isLoading: updateOwnerOccupiedPropertyIsLoading } =
    useUpdateOwnerOccupiedProperty();
  const { addNotification } = useNotifications();
  const [open, setOpen] = useState(false);
  const { mutate: deleteAsset, isLoading: deleteAssetIsLoading } = useDeleteAsset();

  const methods = useForm<AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType>({
    resolver: zodResolver(assetsAndLiabilitiesMortgageOwnerOccupiedFormSchema),
    defaultValues: {
      assignedTo: [],
      value: '',
      ownedOutright: false,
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
        onError: () => addNotification({ title: 'Failed to delete asset' }),
      }
    );
  }, [addNotification, application, asset, backButtonProps.to, deleteAsset, navigate]);

  const handleSave = useCallback(
    ({ resetForm = false }: { resetForm?: boolean } = {}) => {
      if (!application || !asset) return;

      handleSubmit(
        (data) => {
          updateOwnerOccupiedProperty(
            {
              application,
              asset,
              data: {
                ...data,
                liabilities: data.ownedOutright ? [] : data.liabilities,
              },
            },
            {
              onSuccess: () => {
                addNotification({ title: 'Successfully updated asset', severity: 'success' });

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
    [addNotification, application, asset, backButtonProps.to, handleSubmit, navigate, updateOwnerOccupiedProperty]
  );

  const showSaveAndNew = useMemo(
    () => !isCommercialLending && !isCustomerPortal,
    [isCommercialLending, isCustomerPortal]
  );

  return (
    <Stack height={'100%'}>
      <FormProvider {...methods}>
        <MortgageOwnerOccupiedForm
          applicants={applicants}
          unmappedLiabilities={unmappedLiabilities}
          isCustomerPortal={isCustomerPortal}
        />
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
          onClick: () => handleSave(),
          buttonProps: {
            loading: updateOwnerOccupiedPropertyIsLoading,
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
        {...(showSaveAndNew && {
          quaternaryAction: {
            text: 'Save & New',
            onClick: () => handleSave({ resetForm: true }),
            buttonProps: { loading: updateOwnerOccupiedPropertyIsLoading },
          },
        })}
      />
    </Stack>
  );
};
