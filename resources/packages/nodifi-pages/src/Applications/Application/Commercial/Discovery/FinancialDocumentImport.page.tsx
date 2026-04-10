import HelpOutlineOutlinedIcon from '@mui/icons-material/HelpOutlineOutlined';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  ActionButtons,
  FormulaDrawer,
  Modal,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleActionButtons,
  useModal,
} from '@nodifi/ui';
import { useMemo } from 'react';
import { useNavigate, useParams } from 'react-router';

const FinancialDocumentImport = () => {
  const { application, structure, node } = useParams();
  const navigate = useNavigate();

  const [openFormulas] = useModal(Modal.FormulaDrawer);

  const pageActions = useMemo((): ActionButtons[] => {
    return [
      {
        label: 'View Formulas',
        onClick: openFormulas,
        startIcon: HelpOutlineOutlinedIcon,
        variant: 'text',
      },
    ];
  }, [openFormulas]);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={
            <NavigationBack
              label={'Application'}
              onClick={() =>
                navigate(
                  paths.applications.application.commercial.discovery.roleTree.structure.node.financialData.href(
                    application,
                    structure,
                    node
                  )
                )
              }
            />
          }
          title="Import Financial Data"
          endAdornment={<PageTitleActionButtons actions={pageActions} />}
        />
      </PageHeader>

      <PageContent>TODO</PageContent>

      <FormulaDrawer />
    </PageContainer>
  );
};

export default FinancialDocumentImport;
