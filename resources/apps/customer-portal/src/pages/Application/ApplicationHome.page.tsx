import { EnumsApplicationsApplicationFormType } from '@nodifi/types';
import { useApplication } from '@nodifi/ui';
import { useParams } from 'react-router-dom';
import { BusinessApplicationHome } from './BusinessApplicationHome.page';
import { IndividualApplicationHome } from './IndividualApplicationHome.page';

const ApplicationHome = () => {
  const { applicationId } = useParams();
  const { data: application } = useApplication(applicationId);

  if (!application || !applicationId) {
    return null;
  }

  if (application.applicationFormType === EnumsApplicationsApplicationFormType.Individual) {
    return <IndividualApplicationHome />;
  }

  if (application.applicationFormType === EnumsApplicationsApplicationFormType.Business) {
    return <BusinessApplicationHome />;
  }

  throw new Error(`Unsupported application form type: ${application.applicationFormType}`);
};

export default ApplicationHome;
