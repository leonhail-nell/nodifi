import {
  AddPerson as AddPersonBlock,
  AddPersonSchemaType,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  addPersonSchema,
} from '@/components';
import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { FormProvider, useForm } from 'react-hook-form';
import { Link, Location, useLocation, useNavigate, useParams } from 'react-router-dom';

export const AddPerson = () => {
  const { application, structure } = useParams();
  const location: Location<{ type: string; id: string } | undefined> = useLocation();
  const navigate = useNavigate();

  const methods = useForm<AddPersonSchemaType & { sharePercentage: string }>({
    resolver: zodResolver(addPersonSchema),
    defaultValues: {
      // TODO: Add partKindId, kindId, and personId if selecting existing person
      selectExisting: false,
      role: '',
      personalDetails: {
        id: '',
        firstName: '',
        middleName: '',
        lastName: '',
        contactNumber: '',
        email: '',
        address: {
          placeId: undefined,
          streetNumber: undefined,
          streetName: '',
          streetType: '',
          suburb: '',
          state: '',
          postcode: '',
          fullAddress: undefined,
        },
      },
      sharePercentage: '',
    },
  });

  const pageTitle =
    location.state?.type === 'Partner' || location.state?.type === 'Shareholder'
      ? `Add ${location.state?.type} (Individual)`
      : `Add ${location.state?.type}`;

  return (
    <PageContainer size={'lg'}>
      <PageHeader paddingX={3}>
        <Link to={`/application/${application}/discovery/${structure}`}>
          <NavigationBack label={'Discovery'} />
        </Link>

        <PageTitle title={pageTitle} />
      </PageHeader>

      <PageContent paddingX={3}>
        <FormProvider {...methods}>
          <Stack spacing={3}>
            <AddPersonBlock />
          </Stack>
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
