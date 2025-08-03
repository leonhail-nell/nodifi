import { useNavigate } from 'react-router-dom';
import {
  FeasibilityToolSelector,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '../../../components';

export const FeasibilityAddTool = () => {
  const navigate = useNavigate();

  return (
    <PageContainer size="sm" disableGutters={false}>
      <PageHeader>
        <NavigationBack label="Feasibility" buttonProps={{ onClick: () => navigate('../') }} />
        <PageTitle title="Add Tool" />
      </PageHeader>
      <PageContent>
        <FeasibilityToolSelector onSelected={(tool) => navigate(`${tool.value}/create`)} />
      </PageContent>
    </PageContainer>
  );
};
export default FeasibilityAddTool;
