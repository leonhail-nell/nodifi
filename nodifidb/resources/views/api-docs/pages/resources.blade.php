<div id="resources" class="main-section">
    
    <h2><a href="#resources"> Resources </a></h2>
    
    <ul>
        <li><a href="#resource-relationships"> Resource Relationships </a></li>
        <li><a href="#aux-resources"> Auxiliary Resources </a></li>
    </ul>
    
</div>
    
    <br style="margin-bottom: 50px;">

<div id="resources" class="section">

<!-- 	<h2 class="section-title">Getting Started</h2> -->

	<!-- item -->

	<div class="item" id="introduction">

		<h3 class="item-title">Resources</h3>

		<div class="item-content">

			<p>Nodifi API utilises RESTful resources inline with the <a href="https://jsonapi.org/" target="_blank">json:api</a> specification. CRUD operations are performed on the resources via Get, Post, Patch and Delete methods. Post and Patch methods require a payload to describe the data you wish to write.</p>

			<h4 class="item-title">More Info on Resources</h3>

			<p>Each resource is documented in detail on its page, found under the <strong>Resources</strong> category in the left sidebar menu.</p>

		</div>

	</div>



</div>

<hr style="margin-bottom: 50px;">

<div id="resource-relationships" class="section">

<!-- 	<h2 class="section-title">Getting Started</h2> -->

	<!-- item -->

	<div class="item" id="introduction">

		<h3 class="item-title">Resource Relationships</h3>

		<div class="item-content">

			<h4 class="mb-5">Applications, Groups and FAM Resources</h4>
			<strong>An Application MUST belong to a Group</strong>
			<p>An application MUST be related to a group on its creation. So before you create an application, you will need to have a group to reference. Nodifi will set up a group. You should be able to fetch it via the the groups resource.</p>

			<strong>A FAM Resource MUST belong to an Application</strong>
			<p>A FAM (Finance Application Model) resource is any resource that houses data needed for a finance application e.g. loans, assets, addresses, people, businesses etc. These resources MUST be related to an application on their creation.</p>

            <a class="anchor" id="related-resources"></a>
			<h3>Related Resources</h3>
			<p>There are 2 primary ways to navigate to and retrieve related resources.</p>

			<p>
			<ol>
				<li>
            <a class="anchor" id="related-resources__include"></a>
			<strong>Include Query</strong><br>
			Use the <code>include</code> query parameter to include related resources in the response document e.g.<br><code>applications/99?include=loan,assets,people</code> will return a document with the application record (id <code>99</code>) as the primary data and the related loan, assets and people records as the included data. See the <a href="https://jsonapi.org/" target="_blank">json:api</a> specification for more details.
				<ul>
					<li style="margin-top:20px;">
					<strong>Wildcard Include</strong> - all related records can be retrieved using a wildcard e.g. <code>applications/99?include=*</code> will return a document with the application record (id <code>99</code>) as the primary data and all related records as included data.
					</li>
				</ul>


				</li>
				<li>
			<strong>Related Resource Endpoint</strong><br>
			Any related resource can be targeted directly e.g. <code>applications/99/people</code> will return a document with all of the records that are related to application <code>99</code> via the people relationship, as the primary data. See the <a href="https://jsonapi.org/" target="_blank">json:api</a> specification for more details.
				</li>
			</ol>
			</p>

            <a class="anchor" id="relationship-data__excluded"></a>
			<strong>Excluded Relationship Data</strong>
			<p>
				Some resources will sometimes exclude their relationship data due to the large number of related records. Including them in the payload will result in very slow encoding speed. Hidden relationship data will also not be available for <code>include query</code> (See <a href="#related-resources__include">here</a>)
			</p>
			<p>
				For example, if we had a <code>loans</code> record (id <code>1</code>) that was related to a <code>kinds</code> record (id <code>2-2</code>) then if we requested the <code>loans</code> record, we would see the <code>kinds</code> record in it's relationships...
			</p>
			<pre>
				<code>
{
    "data": {
        "type": "loans",
        "id": "1",
        "attributes": {
	        ...
        },
        "relationships": {
            "kind": {
                "data": {
                    "type": "kinds",
                    "id": "2-2"
                },
                ...
            },
            ...
				</code>
			</pre>
			<p>However, if we made the inverse request (requested the <code>kinds</code> record) we would not expect to see the <code>loans</code> record in the relationships. Instead we will see something like this...
			<pre>
				<code>
{
    "data": {
        "type": "kinds",
        "id": "2-2",
        "attributes": {
	        ...
        },
        "relationships": {
            "loans": {
                "meta": {
                    "data-excluded": 1
                },
                "links": {
                    "related": "{{$api_url}}/kinds/2-2/loans",
                    "self": "{{$api_url}}/kinds/2-2/relationships/loans"
                }
            },
            ...
				</code>
			</pre>

            <p>
            Going to the link in <code>links.related</code> will return the related data resource(s). For example, going to <code>{{$api_url}}/kinds/2-2/loans</code> will return the following payload:
            </p>

			@include('api-docs.resources.loans.blade.kind-many-related')

            <p>
            On the other hand, going to the link in <code>links.self</code> will <b>only return the ID</b>(s) of the related data resource(s). <br>For example, going to <code>{{$api_url}}/kinds/2-2/relationships/loans</code> will return the following payload:
            </p>

			@include('api-docs.resources.loans.blade.kind-many-self')

            <a class="anchor" id="relationship-data__filtered"></a>
			<strong>Filtered Relationship Data</strong>
			<p>
				There are times when a user doesn't have access to all related records because his role. He can determine this when the relationship has a <code>meta</code> property with a a key-value of <code>data-filtered-by-auth: 1</code>.
			</p>

            @include('api-docs.getting-started.meta-relationships-filtered')

            <p><span style="color:red">*</span> This <b>only</b> applies if a record <code>has-many</code> related records of a resource.</p>

            <a class="anchor" id="relationship-update-strategies"></a>
			<h3>Relationship Update Strategies</h3>
			<p>
			When updating (patching) a resource, a strategy can be nominated to control how each relationship is updated. The 3 strategies are <code>attach</code>, <code>detach</code> or <code>replace</code>. If a strategy is not nominated, the <code>attach</code> strategy will be used by default. This functionality is a deviation from the json:api spec. It has been implemented for pragmatic purposes.
			</p>

			<h4>Attach</h4>
			<p class="my-4">
				Adds the payload records to the existing relationship. Does not affect any existing records in the relationship.
			</p>
			<p class="my-4">
				Example using the <code>attach</code> strategy:
			</p>
<pre><code>
// Initial data:

"relationships": {
    "users": {
        "data": [
            {
                "type": "users",
                "id": “1”
            }
        ]
    }
}

// PATCH request data

"relationships": {
    "users": {
        "data": [
            {
                "type": "users",
                "id": “2”
            }
        ],
        “meta”: {
            “strategy”: “attach”
        }
    }
}

// Result data (id 2 has been attached):

"relationships": {
      "users": {
          "data": [
              {
                  "type": "users",
                  "id": “1”
              },
              {
                  "type": "users",
                  "id": “2”
              }
          ]
      }
}
</code></pre>

			<h4>Detach</h4>
			<p class="my-4">
				Detaches the payload records from the relationship (if they exist).
			</p>
			<p class="my-4">
				Example using the <code>detach</code> strategy:
			</p>
<pre><code>
// Initial data:

"relationships": {
    "users": {
        "data": [
              {
                  "type": "users",
                  "id": “1”
              },
              {
                  "type": "users",
                  "id": “2”
              }
        ]
    }
}

// PATCH request data

"relationships": {
    "users": {
        "data": [
            {
                "type": "users",
                "id": “2”
            }
        ],
        “meta”: {
            “strategy”: “detach”
        }
    }
}

// Result data (id 2 has been detached):

"relationships": {
      "users": {
          "data": [
              {
                  "type": "users",
                  "id": “1”
              }
          ]
      }
}
</code></pre>

			<h4>Replace</h4>
			<p class="my-4">
				Clears all existing records in the relationship and replaces with the payload record. This can also be used to clear all records by using an empty array for data.
			</p>
			<p class="my-4">
				Example using the <code>replace</code> strategy:
			</p>
<pre><code>
// Initial data:

"relationships": {
    "users": {
        "data": [
              {
                  "type": "users",
                  "id": “1”
              },
              {
                  "type": "users",
                  "id": “2”
              }
        ]
    }
}

// PATCH request data

"relationships": {
    "users": {
        "data": [
            {
                "type": "users",
                "id": “3”
            }
        ],
        “meta”: {
            “strategy”: “replace”
        }
    }
}

// Result data (id 1 and 2 have been replace by id 3):

"relationships": {
      "users": {
          "data": [
              {
                  "type": "users",
                  "id": “3”
              }
          ]
      }
}
</code></pre>

			<h4>Default</h4>
			<p class="my-4">
				When the strategy is not defined, the API will default to the <code>attach</code> strategy.
			</p>
			<p class="my-4">
				Example without strategy:
			</p>
<pre><code>
// Initial data:

"relationships": {
    "users": {
        "data": [
              {
                  "type": "users",
                  "id": “1”
              }
        ]
    }
}

// PATCH request data

"relationships": {
    "users": {
        "data": [
            {
                "type": "users",
                "id": “2”
            }
        ]
    }
}

// Result data (id 2 has been attached):

"relationships": {
      "users": {
          "data": [
              {
                  "type": "users",
                  "id": “1”
              },
              {
                  "type": "users",
                  "id": “2”
              }
          ]
      }
}
</code></pre>

			<h4>Multiple Strategies</h4>
			<p class="my-4">
				The strategy is respective to the relationship it's defined in. This means different strategies can be used for different relationships in the 1 request.
			</p>
			<p class="my-4">
				Example using multiple strategies:
			</p>
<pre><code>

// Initial data:

"relationships": {
    "users": {
        "data": [
            {
                "type": "users",
                "id": "1"
            }
        ]
    },
    "parts": {
        "data": [
            {
                "type": "parts",
                "id": "1"
            }
        ]
    }
}

// PATCH request data

"relationships": {
    "users": {
        "data": [
            {
                "type": "users",
                "id": "2"
            }
        ],
        "meta": {
            "strategy": "attach"
        }
    },
    "parts": {
        "data": [
            {
                "type": "parts",
                "id": "2"
            }
        ],
        "meta": {
            "strategy": "replace"
        }
    }
}

// Result data (users id 2 has been attached and parts id 2 has replaced parts id 1)

"relationships": {
    "users": {
        "data": [
            {
                "type": "users",
                "id": "1"
            },
            {
                "type": "users",
                "id": "2"
            }
        ]
    },
    "parts": {
        "data": [
            {
                "type": "parts",
                "id": "2"
            }
        ]
    }
}
</code></pre>


	</div>

</div>

<hr style="margin-bottom: 50px;">

<div id="aux-resources" class="section">
    
    <div class="item" id="introduction">
    
        <h3 class="item-title">Auxiliary Resources</h3>

        <div class="item-content">

            <p>Auxiliary Resources are the supplementary support to <strong>FAM resources</strong>. CRUD operations are also performed on these resources via Get, Post, Patch and Delete methods. Post and Patch methods require a payload to describe the data you wish to write.</p>

            <h4 class="item-title">More Info on Auxiliary Resources</h3>

            <p>Each resource is documented in detail on its page, found under the <strong>Auxiliary Resources</strong> category in the left sidebar menu.</p>

        </div>

    </div>     
    
</div>

