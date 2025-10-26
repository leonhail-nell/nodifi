import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { NodifiEnumKindsAsset, TypeOfNodifiEnumKindsLiability } from '@nodifi/types';
import { useCallback, useEffect, useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useLocation, useNavigate, useParams } from 'react-router-dom';
import { useApplicationType, useCreateInvestmentProperty, useGetUnmappedLiabilities } from '../../../hooks';
import { useNotifications, usePlatformContext } from '../../../providers';
import {
  AssetsAndLiabilitiesPropertyInvestmentFormSchemaType,
  assetsAndLiabilitiesPropertyInvestmentFormSchema,
} from '../../../schemas';
import { AddAssetsAndLiabilitiesComponentMapperFormProps } from '../../../types';
import { PageActions } from '../../common/Page/PageActions.component';
import { PropertyInvestmentForm } from './PropertyInvestmentForm.component';

type AddInvestmentFormProps = {
  liability?: Extract<TypeOfNodifiEnumKindsLiability, '13-19' | '13-20'>;
} & AddAssetsAndLiabilitiesComponentMapperFormProps;

export const AddInvestmentForm = ({
  liability,
  assignedTo,
  assignedToKind,
  applicants,
  backButtonProps,
  onSuccess,
}: AddInvestmentFormProps) => {
  const navigate = useNavigate();
  const location = useLocation();
  const { application } = useParams();
  const { isCommercial: isCommercialLending } = useApplicationType();
  const { isCustomerPortal } = usePlatformContext();
  const { mutate: createInvestmentProperty, isLoading: createInvestmentPropertyIsLoading } =
    useCreateInvestmentProperty();
  const { data: unmappedLiabilities } = useGetUnmappedLiabilities(application, NodifiEnumKindsAsset.InvestmentProperty);
  const { addNotification } = useNotifications();

  const methods = useForm<AssetsAndLiabilitiesPropertyInvestmentFormSchemaType>({
    resolver: zodResolver(assetsAndLiabilitiesPropertyInvestmentFormSchema),
    defaultValues: {
      assignedTo,
      assignedToKind,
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
      liabilities: liability
        ? [
            {
              kind: liability,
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
      income: null,
    },
    mode: 'onBlur',
  });
  const { handleSubmit, reset, setValue } = methods;

  const handleSave = useCallback(
    ({ resetForm }: { resetForm: boolean }) => {
      if (!application) return;

      handleSubmit(
        (data) => {
          createInvestmentProperty(
            {
              application,
              data,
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
      createInvestmentProperty,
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
        <PropertyInvestmentForm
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
            loading: createInvestmentPropertyIsLoading,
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
            buttonProps: { loading: createInvestmentPropertyIsLoading },
          },
        })}
      />
    </Stack>
  );
};
