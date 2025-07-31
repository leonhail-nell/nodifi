import { forwardRef } from 'react';
import { useNavigate } from 'react-router-dom';
import {
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  ServiceabilityCalculatorForm,
} from '../components';
import { useCurrentUser } from '../hooks';
import { ServiceabilityCalculatorSchemaType } from '../schemas';
import { FormHandle } from '../types';

export const ServiceabilityCalculator = forwardRef<FormHandle<ServiceabilityCalculatorSchemaType>, object>(() => {
  const navigate = useNavigate();
  const { isNodifiCRM } = useCurrentUser();

  return (
    <PageContainer size={'lg'}>
      <PageHeader>
        <NavigationBack label="Tools" buttonProps={{ onClick: () => navigate('/tools') }} hide={isNodifiCRM} />
        <PageTitle title="Servicing Calculator" />
      </PageHeader>

      <PageContent>
        <ServiceabilityCalculatorForm />
      </PageContent>
    </PageContainer>
  );
});
export default ServiceabilityCalculator;
