import { useRouter } from '@/hooks';
import { entity, scenario, scenario2, scenarios } from '@/pages/CommercialLending/Scenarios/scenario.fixtures';
import { useHttpClientContext } from '@/providers';
import { scenariosRoutes } from '@/routes';
import { HttpClientInterface } from '@/utils';
import type { StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { RouteObject, RouterProvider } from 'react-router-dom';

const AppId = 'cfd91ebf-c787-307b-adde-f460fea7c5f2';

const routes = (client: HttpClientInterface): RouteObject[] => [
  {
    path: '/v2/applications/:application',
    children: scenariosRoutes(client),
  },
];

const meta = {
  title: 'Application Steps/Commercial Lending/Scenarios',
  component: <></>,
  design: {
    type: 'figma',
    url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=22764%3A334868&mode=dev',
  },
  parameters: {
    layout: 'fullHeight',
  },
  tags: ['features', 'enquiry'],
};

type Story = StoryObj;

export default meta;

export const ScenariosIndex: Story = {
  decorators: [
    () => {
      const { client } = useHttpClientContext();
      const router = useRouter(routes(client), [`/v2/applications/${AppId}/scenarios`], true);

      return <RouterProvider router={router} />;
    },
  ],
  parameters: {
    mocks: [
      http.get(`/applications/${AppId}/forms/commercial-scenarios`, () => {
        return HttpResponse.json(scenarios);
      }),
      http.get(`/applications/${AppId}/forms/commercial-scenarios/1`, () => {
        return HttpResponse.json(scenario);
      }),
      http.get(`/applications/${AppId}/forms/commercial-scenarios/2`, () => {
        return HttpResponse.json(scenario2);
      }),
      http.post(`/applications/${AppId}/forms/commercial-scenarios`, () => {
        return HttpResponse.json(scenario);
      }),
      http.get(`/applications/${AppId}/forms/commercial-scenarios/*/commercial-scenario-entities/*`, () => {
        return HttpResponse.json(entity);
      }),
    ],
  },
};

export const EditScenario: Story = {
  decorators: [
    () => {
      const { client } = useHttpClientContext();
      const router = useRouter(routes(client), [`/v2/applications/${AppId}/scenarios/2`], true);

      return <RouterProvider router={router} />;
    },
  ],
  parameters: {
    mocks: [
      http.get(`/applications/${AppId}/forms/commercial-scenarios`, () => {
        return HttpResponse.json(scenarios);
      }),
      http.get(`/applications/${AppId}/forms/commercial-scenarios/*`, () => {
        return HttpResponse.json(scenario);
      }),
      http.get(`/applications/${AppId}/forms/commercial-scenarios/*/commercial-scenario-entities/*`, () => {
        return HttpResponse.json(entity);
      }),
    ],
  },
};

export const EditScenarioEntity: Story = {
  decorators: [
    () => {
      const { client } = useHttpClientContext();
      const router = useRouter(routes(client), [`/v2/applications/${AppId}/scenarios/2/4`], true);

      return <RouterProvider router={router} />;
    },
  ],
  parameters: {
    mocks: [
      http.get(`/applications/${AppId}/forms/commercial-scenarios/*/commercial-scenario-entities/*`, () => {
        return HttpResponse.json(entity);
      }),
    ],
  },
};

export const CreateScenarioEntity: Story = {
  decorators: [
    () => {
      const { client } = useHttpClientContext();
      const router = useRouter(routes(client), [`/v2/applications/${AppId}/scenarios/2/create`], true);

      return <RouterProvider router={router} />;
    },
  ],
};
