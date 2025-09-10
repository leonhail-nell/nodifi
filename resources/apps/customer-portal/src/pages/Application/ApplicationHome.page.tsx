import { EnumsApplicationsApplicationFormType } from '@nodifi/types';
import { useApplication } from '@nodifi/ui';
import { useParams } from 'react-router-dom';
import { BusinessApplicationHome } from './BusinessApplicationHome.page';
import { IndividualApplicationHome } from './IndividualApplicationHome.page';

const ApplicationHome = () => {
  const { application } = useParams();
  const { data: applicationData } = useApplication(application);

  if (!applicationData || !application) {
    return null;
  }

  if (applicationData.applicationFormType === EnumsApplicationsApplicationFormType.Individual) {
    return <IndividualApplicationHome />;
  }

  if (applicationData.applicationFormType === EnumsApplicationsApplicationFormType.Business) {
    return <BusinessApplicationHome />;
  }

  throw new Error(`Unsupported application form type: ${applicationData.applicationFormType}`);
};

export default ApplicationHome;
