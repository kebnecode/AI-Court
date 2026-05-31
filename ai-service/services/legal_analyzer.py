from langchain_openai import ChatOpenAI
from langchain.chains import LLMChain
from langchain.prompts import PromptTemplate
import os
import json

class LegalAnalyzer:
    def __init__(self):
        self.llm = ChatOpenAI(
            model="gpt-4",
            temperature=0.3,
            api_key=os.getenv("OPENAI_API_KEY")
        )
    
    def research(self, query: str) -> dict:
        """Legal research assistant"""
        try:
            research_prompt = PromptTemplate(
                input_variables=["query"],
                template="""
                You are an expert Nigerian legal research assistant. Answer the following legal query comprehensively.
                
                Legal Query: {query}
                
                Provide:
                1. Direct answer to the query
                2. Relevant Nigerian laws and statutes
                3. Key case law references
                4. Legal principles applicable
                5. Practical recommendations
                
                Format as JSON with keys: answer, laws, case_law, principles, recommendations, confidence
                """
            )
            
            chain = LLMChain(llm=self.llm, prompt=research_prompt)
            result = chain.run(query=query)
            
            import re
            json_match = re.search(r'\{.*\}', result, re.DOTALL)
            if json_match:
                parsed_result = json.loads(json_match.group())
                return {
                    "success": True,
                    "answer": parsed_result.get("answer", ""),
                    "laws": parsed_result.get("laws", []),
                    "case_law": parsed_result.get("case_law", []),
                    "principles": parsed_result.get("principles", []),
                    "recommendations": parsed_result.get("recommendations", []),
                    "confidence": parsed_result.get("confidence", 80)
                }
            else:
                return {"success": True, "answer": result, "confidence": 75}
                
        except Exception as e:
            raise Exception(f"Legal research failed: {str(e)}")
    
    def analyze_contract(self, text: str) -> dict:
        """Analyze legal contracts"""
        try:
            if len(text) > 10000:
                text = text[:10000] + "... [truncated]"
            
            contract_prompt = PromptTemplate(
                input_variables=["text"],
                template="""
                You are an expert contract lawyer specializing in Nigerian law. Analyze the following contract.
                
                Contract Text: {text}
                
                Provide:
                1. Contract type and purpose
                2. Key clauses identified
                3. Potential risks or red flags
                4. Missing standard clauses
                5. Recommendations for improvement
                6. Overall risk assessment (low/medium/high)
                
                Format as JSON with keys: type, clauses, risks, missing_clauses, recommendations, risk_level, confidence
                """
            )
            
            chain = LLMChain(llm=self.llm, prompt=contract_prompt)
            result = chain.run(text=text)
            
            import re
            json_match = re.search(r'\{.*\}', result, re.DOTALL)
            if json_match:
                parsed_result = json.loads(json_match.group())
                return {
                    "success": True,
                    "type": parsed_result.get("type", ""),
                    "clauses": parsed_result.get("clauses", []),
                    "risks": parsed_result.get("risks", []),
                    "missing_clauses": parsed_result.get("missing_clauses", []),
                    "recommendations": parsed_result.get("recommendations", []),
                    "risk_level": parsed_result.get("risk_level", "medium"),
                    "confidence": parsed_result.get("confidence", 80)
                }
            else:
                return {"success": True, "analysis": result, "confidence": 75}
                
        except Exception as e:
            raise Exception(f"Contract analysis failed: {str(e)}")
    
    def predict_outcome(self, description: str, precedents: list = []) -> dict:
        """Predict case outcome based on description and precedents"""
        try:
            precedent_text = "\n".join([f"- {p}" for p in precedents]) if precedents else "No precedents provided"
            
            prediction_prompt = PromptTemplate(
                input_variables=["description", "precedents"],
                template="""
                You are an expert Nigerian legal analyst. Based on the case description and relevant precedents, 
                predict the likely outcome.
                
                Case Description: {description}
                
                Relevant Precedents:
                {precedents}
                
                Provide:
                1. Predicted outcome (favorable/unfavorable/mixed)
                2. Probability percentage (0-100)
                3. Key factors influencing the outcome
                4. Strengths of the case
                5. Weaknesses of the case
                6. Recommendations for improving chances
                
                Format as JSON with keys: predicted_outcome, probability, factors, strengths, weaknesses, recommendations, confidence
                """
            )
            
            chain = LLMChain(llm=self.llm, prompt=prediction_prompt)
            result = chain.run(description=description, precedents=precedent_text)
            
            import re
            json_match = re.search(r'\{.*\}', result, re.DOTALL)
            if json_match:
                parsed_result = json.loads(json_match.group())
                return {
                    "success": True,
                    "predicted_outcome": parsed_result.get("predicted_outcome", ""),
                    "probability": parsed_result.get("probability", 50),
                    "factors": parsed_result.get("factors", []),
                    "strengths": parsed_result.get("strengths", []),
                    "weaknesses": parsed_result.get("weaknesses", []),
                    "recommendations": parsed_result.get("recommendations", []),
                    "confidence": parsed_result.get("confidence", 70)
                }
            else:
                return {"success": True, "prediction": result, "confidence": 65}
                
        except Exception as e:
            raise Exception(f"Outcome prediction failed: {str(e)}")
