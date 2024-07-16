import { AssetAndLiabilityForm, PageActions } from '@/components';
import {
  AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType,
  assetsAndLiabilitiesAssetAndLiabilityFormSchema,
} from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { useCallback, useEffect, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

export type AddAssetAndLiabilityFormProps = {
  kind: string;
  applicants: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
  liability?: string; // Todo: use type during Add asset and liability integration -> Extract<TypeOfNodifiEnumKindsLiability, '13-9' | '13-10' | '13-11'>;
  household?: boolean;
};

export const AddAssetAndLiabilitiesForm = ({
  kind,
  applicants,
  liability,
  household = false,
}: AddAssetAndLiabilityFormProps) => {
  const [liabilityKind, setLiabilityKind] = useState(liability);
  const navigate = useNavigate();

  const methods = useForm<AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType>({
    resolver: zodResolver(assetsAndLiabilitiesAssetAndLiabilityFormSchema),
    defaultValues: {
      assignTo: [],
      assetDetails: {
        kind,
        assetValue: '',
        description: '',
        yearOfManufacture: null,
        make: '',
        model: '',
      },
      liabilityDetails: {
        kind: '',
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
    },
    mode: 'onBlur',
  });
  const { setValue, handleSubmit } = methods;

  const handleSave = useCallback(() => {
    handleSubmit(
      (data) => console.log('Success!', data),
      (errors) => console.warn('Form errors:', errors)
    )();
  }, [handleSubmit]);

  useEffect(() => {
    if (household) {
      setValue(
        'assignTo',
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
          liability={liabilityKind}
          onClickAddLiability={(liabilityKind) => setLiabilityKind(liabilityKind)}
          onClickRemoveLiability={() => setLiabilityKind(undefined)}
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
