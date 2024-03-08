import {
  AddBusiness as AddBusinessBlock,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '@/components';
import { NodifiEnumKindsPart } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { FormProvider, useForm } from 'react-hook-form';
import { Link, Location, useLocation, useNavigate, useParams } from 'react-router-dom';
import {
  CommercialEntitySchemaType,
  commercialEntityFormSchema,
} from '../../../components/Blocks/CommercialLending/Enquiry/CommercialEntity/CommercialEntityForm.schema';

export const AddSpv = () => {
  const { application } = useParams();
  const navigate = useNavigate();
  const location: Location<{ type: string; id: string } | undefined> = useLocation();

  const methods = useForm<CommercialEntitySchemaType>({
    defaultValues: {
      spvPurpose: '',
      entityType: undefined,
      abn: '',
      acn: '',
      legalEntityName: '',
      businessName: '',
      industry: null,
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
      website: '',
      abnRegistrationDate: null,
      gstRegistrationDate: null,
      businessNotes: '',
      selectExisting: false,
    },
    resolver: zodResolver(commercialEntityFormSchema),
    mode: 'onChange',
  });

  const pageTitle =
    location.state?.type === NodifiEnumKindsPart.Partner || location.state?.type === 'Shareholder'
      ? `Add ${location.state?.type} (Business)`
      : `Add ${location.state?.type}`;

  return (
    <PageContainer size={'lg'}>
      <PageHeader paddingX={2}>
        {/* TODO: Add ability to navigate back to role tree main page */}
        <Link to={`/application/${application}/discovery/3hJk9Pq7`}>
          <NavigationBack label="Discovery" />
        </Link>

        <PageTitle title={pageTitle} />
      </PageHeader>

      <PageContent paddingX={2}>
        <FormProvider {...methods}>
          {/* TODO: Add existing business options via hook api call */}
          <AddBusinessBlock
            existingBusinessOptions={undefined}
            isTrust={location.state?.type === NodifiEnumKindsPart.Trustee}
            isSpv
          />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Add',
          onClick: () => undefined,
        }}
        secondaryAction={{
          text: 'Cancel',
          // TODO: Add ability to navigate back to role tree main page
          onClick: () => navigate(`/application/${application}/discovery/3hJk9Pq7`),
        }}
      />
    </PageContainer>
  );
};
