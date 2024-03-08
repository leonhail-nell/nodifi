import {
  AddBusiness as AddBusinessBlock,
  CommercialEntitySchemaType,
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
import { commercialEntityFormSchema } from '../../../components/Blocks/CommercialLending/Enquiry/CommercialEntity/CommercialEntityForm.schema';

export const AddBusiness = () => {
  const { application, structure } = useParams();
  const navigate = useNavigate();
  const location: Location<{ type: string; id: string } | undefined> = useLocation();

  const methods = useForm<CommercialEntitySchemaType>({
    defaultValues: {
      // TODO: Add partKindId, kindId, and businessId if selecting existing business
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
        <Link to={`/application/${application}/discovery/${structure}`}>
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
          onClick: () => navigate(`/application/${application}/discovery/${structure}`),
        }}
      />
    </PageContainer>
  );
};
