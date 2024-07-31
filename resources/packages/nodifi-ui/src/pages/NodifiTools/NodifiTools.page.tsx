import { LayoutGrid, NavigationCard, PageContainer, PageContent, PageHeader, PageTitle } from '@/components';
import { useFeatureAccess } from '@/hooks';
import {
  CalculateOutlined,
  CorporateFareOutlined,
  DirectionsCarOutlined,
  FeedOutlined,
  FormatListBulletedOutlined,
  MapsHomeWorkOutlined,
  MonetizationOnOutlined,
  SearchOutlined,
} from '@mui/icons-material';
import { Link } from 'react-router-dom';

export const NodifiToolsPage = () => {
  const { isAccessible } = useFeatureAccess();

  return (
    <PageContainer size={'lg'}>
      <PageHeader>
        <PageTitle title="Tools" />
      </PageHeader>

      <PageContent>
        <LayoutGrid columnSpacing={3} rowSpacing={3} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
          <Link to={'/glass-guide'} onContextMenu={(e) => e.preventDefault()}>
            <NavigationCard
              id={'glassGuide'}
              icon={DirectionsCarOutlined}
              type="vertical"
              title="Glass's Guide"
              description="Get vehicle information and price guidelines"
              sx={{ height: '100%' }}
            />
          </Link>
          <Link to={'/abr/search/abn'} onContextMenu={(e) => e.preventDefault()}>
            <NavigationCard
              id={'abnLookup'}
              icon={SearchOutlined}
              type="vertical"
              title="ABN Lookup"
              description="Search the Australian Business Register database to find ABN’s and their company details."
              sx={{ height: '100%' }}
            />
          </Link>
          {isAccessible('serviceabilityCalculator') ? (
            <Link to={'/servicing-calculator'} onContextMenu={(e) => e.preventDefault()}>
              <NavigationCard
                id={'servicingCalculator'}
                icon={CalculateOutlined}
                type="vertical"
                title="Servicing Calculator"
                description="Quickly identify lender options based on high level application information."
                sx={{ height: '100%' }}
              />
            </Link>
          ) : null}
          <Link to={'/equifax'} onContextMenu={(e) => e.preventDefault()}>
            <NavigationCard
              id={'equifaxReports'}
              icon={CorporateFareOutlined}
              type="vertical"
              title="Equifax Reports"
              description="Run a selection of Equifax reports including Apply credit reports PPSR."
              sx={{ height: '100%' }}
            />
          </Link>
          <Link to={'/ytd-calculator'} onContextMenu={(e) => e.preventDefault()}>
            <NavigationCard
              id={'payCalculator'}
              icon={MonetizationOnOutlined}
              type="vertical"
              title="Year to Date Pay Calculator"
              description="Calculate the gross or net income for an individual based on a single payslip."
              sx={{ height: '100%' }}
            />
          </Link>
          <Link to={'/property-development-funding-worksheet'} onContextMenu={(e) => e.preventDefault()}>
            <NavigationCard
              id={'propertyDevelopmentFundingWorksheet'}
              icon={MapsHomeWorkOutlined}
              type="vertical"
              title="Property Development Funding Worksheet"
              description="A worksheet to help calculate the feasibility of property development projects."
              sx={{ height: '100%' }}
            />
          </Link>
          <Link to={'/weighted-average-lease-expiry'} onContextMenu={(e) => e.preventDefault()}>
            <NavigationCard
              id={'weightedAverageLeaseCalculator'}
              icon={CorporateFareOutlined}
              type="vertical"
              title="Weighted Average Lease Calculator"
              description="Work out the WALE either by Income or Area."
              sx={{ height: '100%' }}
            />
          </Link>
          <Link to={'/statement-of-position'} onContextMenu={(e) => e.preventDefault()}>
            <NavigationCard
              id={'statementOfPosition'}
              icon={FormatListBulletedOutlined}
              type="vertical"
              title="Statement of Position"
              description="Calculate a Statement of Financial Position for prospective Borrowers or Guarantors."
              sx={{ height: '100%' }}
            />
          </Link>
          <Link to={'/bas-calculator'} onContextMenu={(e) => e.preventDefault()}>
            <NavigationCard
              id={'basCalculator'}
              icon={FeedOutlined}
              type="vertical"
              title="BAS Profit Calculator"
              description="Work through total net income adjusting for Sales/Purchases inclusive or exclusive of GST."
              sx={{ height: '100%' }}
            />
          </Link>
        </LayoutGrid>
      </PageContent>
    </PageContainer>
  );
};
