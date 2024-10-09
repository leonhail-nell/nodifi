import { useApplication } from '@/hooks';
import { NodifiEnumApplicantType } from '@/types/enums';
import { Navigate, Outlet, useParams } from 'react-router-dom';

export const EntitiesLoader = () => {
  const { application } = useParams();
  const { data } = useApplication(application);

  if (!data) {
    return null;
  }

  if (!data.applicationType) {
    throw new Error('Applicant type is required.');
  }

  switch (data.applicantType) {
    case NodifiEnumApplicantType.Business:
      return <Outlet />;
    case NodifiEnumApplicantType.Person:
      return <Navigate to="../loan-details" />;
  }
};
