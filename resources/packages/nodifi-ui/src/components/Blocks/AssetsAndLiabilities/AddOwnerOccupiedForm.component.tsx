import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { NodifiEnumKindsAsset, TypeOfNodifiEnumKindsLiability } from '@nodifi/types';
import { useCallback, useEffect, useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useLocation, useNavigate, useParams } from 'react-router-dom';
import { useApplicationType, useCreateOwnerOccupiedProperty, useGetUnmappedLiabilities } from '../../../hooks';
import { useNotifications, usePlatformContext } from '../../../providers';
import {
  AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType,
  assetsAndLiabilitiesMortgageOwnerOccupiedFormSchema,
} from '../../../schemas';
import { AddAssetsAndLiabilitiesComponentMapperFormProps } from '../../../types';
import { PageActions } from '../../common/Page/PageActions.component';
import { MortgageOwnerOccupiedForm } from './MortgageOwnerOccupiedForm.component';

type AddOwnerOccupiedFormProps = {
  liability?: Extract<TypeOfNodifiEnumKindsLiability, '13-21'>;
} & AddAssetsAndLiabilitiesComponentMapperFormProps;

export const AddOwnerOccupiedForm = ({
  liability,
  assignedTo,
  assignedToKind,
  applicants,
  backButtonProps,
  onSuccess,
}: AddOwnerOccupiedFormProps) => {
  const navigate = useNavigate();
  const location = useLocation();
  const { application } = useParams();
  const { isCommercial: isCommercialLending } = useApplicationType();
  const { isCustomerPortal } = usePlatformContext();
  const { mutate: createOwnerOccupiedProperty, isLoading: createOwnerOccupiedPropertyIsLoading } =
    useCreateOwnerOccupiedProperty();
  const { data: unmappedLiabilities } = useGetUnmappedLiabilities(application, NodifiEnumKindsAsset.OwnerOccupied);
  const { addNotification } = useNotifications();

  const methods = useForm<AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType>({
    resolver: zodResolver(assetsAndLiabilitiesMortgageOwnerOccupiedFormSchema),
    defaultValues: {
      assignedTo,
      assignedToKind,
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
      liabilities: liability
        ? [
            {
              amountOwing: '',
              amountFinanced: '',
              financialInstitution: null,
              otherInstitution: '',
              toBePaidOut: null,
              paymentAmount: '',
              paymentFrequency: null,
            },
          ]
        : [],
    },
    mode: 'onBlur',
  });
  const { handleSubmit, reset, setValue } = methods;

  const handleSave = useCallback(
    ({ resetForm }: { resetForm: boolean }) => {
      if (!application) return;

      handleSubmit(
        (data) => {
          createOwnerOccupiedProperty(
            {
              application,
              data: {
                ...data,
                liabilities: data.ownedOutright ? [] : data.liabilities,
              },
            },
            {
              onSuccess: () => {
                if (resetForm) {
                  reset();
                  onSuccess?.();
                } else {
                  navigate(backButtonProps.to);
                }

                addNotification({ title: 'Successfully added asset', severity: 'success' });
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
    [
      addNotification,
      application,
      backButtonProps.to,
      createOwnerOccupiedProperty,
      handleSubmit,
      navigate,
      reset,
      onSuccess,
    ]
  );

  const showSaveAndNew = useMemo(
    () => !isCommercialLending && !isCustomerPortal,
    [isCommercialLending, isCustomerPortal]
  );

  useEffect(() => {
    if (!location.state) return;

    setValue('value', location.state.amount);
  }, [location, setValue]);

  return (
    <Stack height={'100%'}>
      <FormProvider {...methods}>
        <MortgageOwnerOccupiedForm
          applicants={applicants}
          unmappedLiabilities={unmappedLiabilities}
          isCustomerPortal={isCustomerPortal}
        />
      </FormProvider>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: () => handleSave({ resetForm: false }),
          buttonProps: {
            loading: createOwnerOccupiedPropertyIsLoading,
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate(backButtonProps.to),
        }}
        {...(showSaveAndNew && {
          quaternaryAction: {
            text: 'Save & New',
            onClick: () => handleSave({ resetForm: true }),
            buttonProps: { loading: createOwnerOccupiedPropertyIsLoading },
          },
        })}
      />
    </Stack>
  );
};
