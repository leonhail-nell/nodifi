import {
  AccordionSelectorItem,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  ReferenceEditor,
  ReferencesTypeSelector,
} from '@/components';
import { ReferenceEditorSchemaType } from '@/components/Blocks/References/ReferenceEditor/ReferenceEditor.schema';
import { ReferenceBaseTypeKinds } from '@/constants';
import { TypeOfReferenceBaseTypes } from '@/types';
import { useCallback, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const ReferencesBrokerAdd = () => {
  const [referenceType, setReferenceType] = useState<TypeOfReferenceBaseTypes>();

  const navigate = useNavigate();
  const { application } = useParams();

  const methods = useForm<ReferenceEditorSchemaType, ReferenceEditorSchemaType>({
    defaultValues: {
      referenceType: undefined,
      relationship: undefined,
      businessName: '',
      contactName: '',
      contactPhone: '',
      email: '',
      address: '',
    },
    mode: 'onChange',
  });

  const pageTitle = useMemo(
    () => (referenceType ? `Add ${referenceType} Reference` : 'Add Reference'),
    [referenceType]
  );

  const handleNavigateBack = () => {
    navigate(`/references/${application}`);
  };

  const handleSelectReferenceType = useCallback(
    (item: AccordionSelectorItem<TypeOfReferenceBaseTypes>) => {
      methods.setValue('referenceType', ReferenceBaseTypeKinds[item.value]);

      setReferenceType(item.value);
    },
    [methods]
  );

  return (
    <PageContainer size="sm">
      <PageHeader>
        <NavigationBack label="References" buttonProps={{ onClick: handleNavigateBack }} />

        <PageTitle title={pageTitle} />
      </PageHeader>

      <PageContent>
        {!referenceType ? (
          <ReferencesTypeSelector onSelected={handleSelectReferenceType} />
        ) : (
          <FormProvider {...methods}>
            <ReferenceEditor referenceBaseType={referenceType} />
          </FormProvider>
        )}
      </PageContent>

      {referenceType && (
        <PageActions
          primaryAction={{ text: 'Save', onClick: methods.handleSubmit((data) => console.log(data)) }}
          secondaryAction={{ text: 'Back', onClick: handleNavigateBack }}
        />
      )}
    </PageContainer>
  );
};
